<?php

namespace App\Http\Controllers\Api\Biodata;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;

trait BiodataHelpers
{
    /**
     * FR-10: Cek apakah data sudah diverifikasi.
     * Jika sudah, tolak update kecuali oleh admin.
     */
    protected function checkVerificationLock(User $user): ?JsonResponse
    {
        $profile = $user->profile;

        if ($profile && $profile->status_verifikasi === 'diverifikasi' && $user->role !== 'admin') {
            return response()->json([
                'message' => 'Data Anda sudah diverifikasi dan tidak dapat diubah. Hubungi admin jika ada perubahan yang diperlukan.',
            ], 403);
        }

        return null;
    }

    /**
     * FR-11: Catat perubahan ke activity_logs.
     */
    protected function logActivity(User $user, string $tabName, array $oldData, array $newData): void
    {
        $changes = [];

        foreach ($newData as $key => $value) {
            $old = $oldData[$key] ?? null;

            if ((string) $old !== (string) $value) {
                $changes[] = "{$key}: '{$old}' → '{$value}'";
            }
        }

        if (empty($changes)) {
            return;
        }

        ActivityLog::create([
            'user_id'     => $user->id,
            'action'      => "update_biodata_{$tabName}",
            'description' => 'Perubahan: ' . implode(', ', array_slice($changes, 0, 10))
                . (count($changes) > 10 ? '... +' . (count($changes) - 10) . ' lainnya' : ''),
        ]);
    }
}
