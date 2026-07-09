<?php

namespace App\Http\Controllers\Api\Biodata;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SummaryController extends Controller
{
    /**
     * GET /api/biodata/summary
     * FR-08: Kelengkapan seluruh 5 tab + persentase total untuk progress bar.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->load(['profile', 'alamat', 'ortu', 'sekolah', 'biaya']);

        $tabs = [
            'profile' => $this->evaluateTab(
                $user->profile,
                ['nisn', 'nama', 'nik', 'tempat_lahir', 'tanggal_lahir', 'agama', 'jenis_kelamin', 'golongan_darah', 'no_hp']
            ),
            'alamat' => $this->evaluateTab(
                $user->alamat,
                ['alamat_lengkap', 'rt_rw', 'kecamatan', 'kabupaten_kota', 'provinsi', 'kode_pos']
            ),
            'ortu' => $this->evaluateTab(
                $user->ortu,
                ['nama_ayah', 'nama_ibu', 'pekerjaan_ayah', 'pekerjaan_ibu', 'penghasilan', 'no_hp_wali']
            ),
            'sekolah' => $this->evaluateTab(
                $user->sekolah,
                ['asal_sekolah', 'jurusan', 'tahun_lulus', 'nilai_rata_rata']
            ),
            'biaya' => $this->evaluateTab(
                $user->biaya,
                ['rencana_tinggal', 'estimasi_biaya']
            ),
        ];

        $totalPercentage = round(
            array_sum(array_column($tabs, 'percentage')) / count($tabs),
            1
        );

        $completedTabs = count(array_filter($tabs, fn ($t) => $t['percentage'] >= 100));

        return response()->json([
            'data' => [
                'no_pendaftaran'   => $user->profile?->no_pendaftaran,
                'status_verifikasi' => $user->profile?->status_verifikasi ?? 'menunggu',
                'tabs'              => $tabs,
                'total_percentage'  => $totalPercentage,
                'completed_tabs'    => $completedTabs,
                'total_tabs'        => count($tabs),
                'is_complete'       => $completedTabs === count($tabs),
            ],
        ]);
    }

    private function evaluateTab(?object $model, array $requiredFields): array
    {
        if (! $model) {
            return [
                'status'     => 'belum_diisi',
                'percentage' => 0.0,
                'filled'     => 0,
                'total'      => count($requiredFields),
                'missing'    => $requiredFields,
            ];
        }

        $filled  = [];
        $missing = [];

        foreach ($requiredFields as $field) {
            $value = $model->{$field};
            if (! is_null($value) && $value !== '') {
                $filled[] = $field;
            } else {
                $missing[] = $field;
            }
        }

        $percentage = round((count($filled) / count($requiredFields)) * 100, 1);

        return [
            'status'     => $percentage >= 100 ? 'lengkap' : 'belum_lengkap',
            'percentage' => $percentage,
            'filled'     => count($filled),
            'total'      => count($requiredFields),
            'missing'    => $missing,
        ];
    }
}
