<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\PendaftarProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PendaftarController extends Controller
{
    /**
     * Daftar pendaftar dengan search, filter, pagination (FR-13).
     */
    public function index(Request $request): View
    {
        $query = User::where('role', 'mahasiswa')
            ->with(['profile', 'sekolah']);

        // Search by nama / no_pendaftaran / NIK
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('profile', function ($pq) use ($search) {
                      $pq->where('no_pendaftaran', 'like', "%{$search}%")
                         ->orWhere('nik', 'like', "%{$search}%")
                         ->orWhere('nama', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status verifikasi
        if ($status = $request->input('status')) {
            $query->whereHas('profile', fn ($q) => $q->where('status_verifikasi', $status));
        }

        // Filter by asal sekolah
        if ($sekolah = $request->input('sekolah')) {
            $query->whereHas('sekolah', fn ($q) => $q->where('asal_sekolah', 'like', "%{$sekolah}%"));
        }

        // Filter by rentang tanggal
        if ($dateFrom = $request->input('date_from')) {
            $query->whereHas('profile', fn ($q) => $q->whereDate('created_at', '>=', $dateFrom));
        }
        if ($dateTo = $request->input('date_to')) {
            $query->whereHas('profile', fn ($q) => $q->whereDate('created_at', '<=', $dateTo));
        }

        $pendaftar = $query->latest()->paginate(15)->withQueryString();

        // Daftar sekolah untuk filter dropdown
        $sekolahList = \App\Models\PendaftarSekolah::distinct()->pluck('asal_sekolah')->filter()->sort()->values();

        return view('admin.pendaftar.index', compact('pendaftar', 'sekolahList'));
    }

    /**
     * Detail lengkap pendaftar — 5 tab data (FR-14).
     */
    public function show(User $user): View
    {
        $user->load(['profile', 'alamat', 'ortu', 'sekolah', 'biaya']);

        return view('admin.pendaftar.show', compact('user'));
    }

    /**
     * Verifikasi / Tolak pendaftar (FR-15).
     */
    public function verifikasi(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'status'  => ['required', 'in:diverifikasi,ditolak'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $profile = $user->profile;

        if (! $profile) {
            return back()->with('error', 'Data profile pendaftar tidak ditemukan.');
        }

        $oldStatus = $profile->status_verifikasi;

        $profile->update([
            'status_verifikasi'  => $request->status,
            'catatan_verifikasi' => $request->catatan,
        ]);

        // Log aktivitas admin (FR-17)
        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'verifikasi_pendaftar',
            'description' => "Status pendaftar {$profile->no_pendaftaran} diubah dari '{$oldStatus}' menjadi '{$request->status}'."
                . ($request->catatan ? " Catatan: {$request->catatan}" : ''),
        ]);

        $message = $request->status === 'diverifikasi'
            ? "Pendaftar {$profile->nama} berhasil diverifikasi."
            : "Pendaftar {$profile->nama} ditolak.";

        return back()->with('success', $message);
    }

    /**
     * Export data pendaftar ke CSV (FR-16).
     */
    public function export(Request $request)
    {
        $pendaftar = User::where('role', 'mahasiswa')
            ->with(['profile', 'alamat', 'ortu', 'sekolah', 'biaya'])
            ->get();

        $filename = 'data_pendaftar_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($pendaftar) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM for Excel

            fputcsv($file, [
                'No Pendaftaran', 'Nama', 'Email', 'NISN', 'NIK', 'Tempat Lahir',
                'Tanggal Lahir', 'Agama', 'Jenis Kelamin', 'No HP',
                'Alamat', 'Provinsi', 'Kab/Kota',
                'Nama Ayah', 'Nama Ibu', 'Penghasilan',
                'Asal Sekolah', 'Jurusan', 'Tahun Lulus', 'Nilai Rata-rata',
                'Rencana Tinggal', 'Estimasi Biaya',
                'Status Verifikasi', 'Tanggal Daftar',
            ]);

            foreach ($pendaftar as $u) {
                fputcsv($file, [
                    $u->profile?->no_pendaftaran,
                    $u->profile?->nama ?? $u->name,
                    $u->email,
                    $u->profile?->nisn,
                    $u->profile?->nik,
                    $u->profile?->tempat_lahir,
                    $u->profile?->tanggal_lahir?->format('Y-m-d'),
                    $u->profile?->agama,
                    $u->profile?->jenis_kelamin,
                    $u->profile?->no_hp,
                    $u->alamat?->alamat_lengkap,
                    $u->alamat?->provinsi,
                    $u->alamat?->kabupaten_kota,
                    $u->ortu?->nama_ayah,
                    $u->ortu?->nama_ibu,
                    $u->ortu?->penghasilan,
                    $u->sekolah?->asal_sekolah,
                    $u->sekolah?->jurusan,
                    $u->sekolah?->tahun_lulus,
                    $u->sekolah?->nilai_rata_rata,
                    $u->biaya?->rencana_tinggal,
                    $u->biaya?->estimasi_biaya,
                    $u->profile?->status_verifikasi,
                    $u->profile?->created_at?->format('Y-m-d H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
