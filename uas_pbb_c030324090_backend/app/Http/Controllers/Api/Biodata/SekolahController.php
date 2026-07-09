<?php

namespace App\Http\Controllers\Api\Biodata;

use App\Http\Controllers\Controller;
use App\Http\Requests\Biodata\SekolahRequest;
use App\Models\PendaftarSekolah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SekolahController extends Controller
{
    use BiodataHelpers;

    public function show(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $request->user()->sekolah,
        ]);
    }

    public function update(SekolahRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($locked = $this->checkVerificationLock($user)) {
            return $locked;
        }

        $existing = $user->sekolah;
        $oldData  = $existing ? $existing->only(array_keys($request->validated())) : [];

        $sekolah = PendaftarSekolah::updateOrCreate(
            ['user_id' => $user->id],
            $request->validated()
        );

        $this->logActivity($user, 'sekolah', $oldData, $request->validated());

        return response()->json([
            'message' => 'Data sekolah berhasil disimpan.',
            'data'    => $sekolah->fresh(),
        ]);
    }
}
