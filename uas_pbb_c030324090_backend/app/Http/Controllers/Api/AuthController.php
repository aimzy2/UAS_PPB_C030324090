<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\PendaftarProfile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * FR-01 & FR-02: Register akun baru + generate no_pendaftaran otomatis.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'mahasiswa',
        ]);

        // Buat record pendaftar_profile kosong agar siap diisi.
        // no_pendaftaran akan digenerate otomatis oleh model boot event.
        $profile = PendaftarProfile::create([
            'user_id' => $user->id,
            'nama'    => $user->name,
        ]);

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => 'Registrasi berhasil.',
            'data'    => [
                'user'            => $user->only('id', 'name', 'email', 'role'),
                'no_pendaftaran'  => $profile->no_pendaftaran,
                'token'           => $token,
            ],
        ], 201);
    }

    /**
     * FR-03: Login & return Sanctum token.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        if (! Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        $user  = Auth::user();
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'data'    => [
                'user'  => $user->only('id', 'name', 'email', 'role'),
                'token' => $token,
            ],
        ]);
    }

    /**
     * Logout — revoke current token only (bukan semua token).
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }

    /**
     * FR-08: Return user data + persentase kelengkapan form per tab.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->load(['profile', 'alamat', 'ortu', 'sekolah', 'biaya']);

        $completeness = $this->calculateCompleteness($user);

        return response()->json([
            'data' => [
                'user'         => $user->only('id', 'name', 'email', 'role'),
                'profile'      => $user->profile,
                'completeness' => $completeness,
            ],
        ]);
    }

    /**
     * FR-04: Kirim link reset password via email.
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                'message' => 'Link reset password telah dikirim ke email Anda.',
            ]);
        }

        throw ValidationException::withMessages([
            'email' => [__($status)],
        ]);
    }

    /**
     * FR-04: Reset password menggunakan token dari email.
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'token'    => ['required'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'min:8', 'confirmed', 'regex:/[a-zA-Z]/', 'regex:/[0-9]/'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();

                // Revoke all existing tokens on password reset
                $user->tokens()->delete();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json([
                'message' => 'Password berhasil direset. Silakan login kembali.',
            ]);
        }

        throw ValidationException::withMessages([
            'email' => [__($status)],
        ]);
    }

    /**
     * Hitung persentase kelengkapan data per tab dan total.
     */
    private function calculateCompleteness(User $user): array
    {
        $tabs = [
            'profile' => $this->calcTabProfile($user),
            'alamat'  => $this->calcTabAlamat($user),
            'ortu'    => $this->calcTabOrtu($user),
            'sekolah' => $this->calcTabSekolah($user),
            'biaya'   => $this->calcTabBiaya($user),
        ];

        $total = count($tabs) > 0
            ? round(array_sum(array_column($tabs, 'percentage')) / count($tabs), 1)
            : 0;

        return [
            'tabs'             => $tabs,
            'total_percentage' => $total,
            'completed_tabs'   => count(array_filter($tabs, fn ($t) => $t['percentage'] === 100.0)),
            'total_tabs'       => count($tabs),
        ];
    }

    private function calcTabProfile(User $user): array
    {
        if (! $user->profile) {
            return ['percentage' => 0.0, 'filled' => 0, 'total' => 10];
        }

        $fields = ['nisn', 'nama', 'nik', 'tempat_lahir', 'tanggal_lahir', 'agama', 'jenis_kelamin', 'golongan_darah', 'no_hp', 'npwp'];
        $filled = collect($fields)->filter(fn ($f) => ! empty($user->profile->{$f}))->count();
        // npwp is optional, so we count 9 required fields
        $required = 9;
        $filled   = min($filled, $required + 1); // npwp counts as bonus

        return [
            'percentage' => round(min(($filled / $required) * 100, 100), 1),
            'filled'     => $filled,
            'total'      => count($fields),
        ];
    }

    private function calcTabAlamat(User $user): array
    {
        if (! $user->alamat) {
            return ['percentage' => 0.0, 'filled' => 0, 'total' => 6];
        }

        $fields = ['alamat_lengkap', 'rt_rw', 'kecamatan', 'kabupaten_kota', 'provinsi', 'kode_pos'];
        $filled = collect($fields)->filter(fn ($f) => ! empty($user->alamat->{$f}))->count();

        return [
            'percentage' => round(($filled / count($fields)) * 100, 1),
            'filled'     => $filled,
            'total'      => count($fields),
        ];
    }

    private function calcTabOrtu(User $user): array
    {
        if (! $user->ortu) {
            return ['percentage' => 0.0, 'filled' => 0, 'total' => 6];
        }

        $fields = ['nama_ayah', 'nama_ibu', 'pekerjaan_ayah', 'pekerjaan_ibu', 'penghasilan', 'no_hp_wali'];
        $filled = collect($fields)->filter(fn ($f) => ! empty($user->ortu->{$f}))->count();

        return [
            'percentage' => round(($filled / count($fields)) * 100, 1),
            'filled'     => $filled,
            'total'      => count($fields),
        ];
    }

    private function calcTabSekolah(User $user): array
    {
        if (! $user->sekolah) {
            return ['percentage' => 0.0, 'filled' => 0, 'total' => 4];
        }

        $fields = ['asal_sekolah', 'jurusan', 'tahun_lulus', 'nilai_rata_rata'];
        $filled = collect($fields)->filter(fn ($f) => ! empty($user->sekolah->{$f}))->count();

        return [
            'percentage' => round(($filled / count($fields)) * 100, 1),
            'filled'     => $filled,
            'total'      => count($fields),
        ];
    }

    private function calcTabBiaya(User $user): array
    {
        if (! $user->biaya) {
            return ['percentage' => 0.0, 'filled' => 0, 'total' => 2];
        }

        $fields = ['rencana_tinggal', 'estimasi_biaya'];
        $filled = collect($fields)->filter(fn ($f) => ! empty($user->biaya->{$f}))->count();

        return [
            'percentage' => round(($filled / count($fields)) * 100, 1),
            'filled'     => $filled,
            'total'      => count($fields),
        ];
    }
}
