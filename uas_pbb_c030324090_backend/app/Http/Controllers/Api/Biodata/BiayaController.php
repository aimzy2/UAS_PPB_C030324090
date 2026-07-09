<?php

namespace App\Http\Controllers\Api\Biodata;

use App\Http\Controllers\Controller;
use App\Http\Requests\Biodata\BiayaRequest;
use App\Models\PendaftarBiaya;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BiayaController extends Controller
{
    use BiodataHelpers;

    public function show(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $request->user()->biaya,
        ]);
    }

    public function update(BiayaRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($locked = $this->checkVerificationLock($user)) {
            return $locked;
        }

        $existing = $user->biaya;
        $oldData  = $existing ? $existing->only(array_keys($request->validated())) : [];

        $biaya = PendaftarBiaya::updateOrCreate(
            ['user_id' => $user->id],
            $request->validated()
        );

        $this->logActivity($user, 'biaya', $oldData, $request->validated());

        return response()->json([
            'message' => 'Data biaya hidup berhasil disimpan.',
            'data'    => $biaya->fresh(),
        ]);
    }
}
