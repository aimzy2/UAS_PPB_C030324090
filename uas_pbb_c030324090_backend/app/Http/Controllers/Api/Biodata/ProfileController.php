<?php

namespace App\Http\Controllers\Api\Biodata;

use App\Http\Controllers\Controller;
use App\Http\Requests\Biodata\ProfileRequest;
use App\Models\PendaftarProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    use BiodataHelpers;

    /**
     * GET /api/biodata/profile — Ambil data profile pendaftar.
     */
    public function show(Request $request): JsonResponse
    {
        $profile = $request->user()->profile;

        return response()->json([
            'data' => $profile,
        ]);
    }

    /**
     * PUT /api/biodata/profile — Simpan/update data profile (partial save FR-07).
     */
    public function update(ProfileRequest $request): JsonResponse
    {
        $user = $request->user();

        // FR-10: Cek verification lock
        if ($locked = $this->checkVerificationLock($user)) {
            return $locked;
        }

        $existing = $user->profile;
        $oldData  = $existing ? $existing->only($request->validated()) : [];

        $profile = PendaftarProfile::updateOrCreate(
            ['user_id' => $user->id],
            $request->validated()
        );

        // FR-11: Audit trail
        $this->logActivity($user, 'profile', $oldData, $request->validated());

        return response()->json([
            'message' => 'Data profile berhasil disimpan.',
            'data'    => $profile->fresh(),
        ]);
    }
}
