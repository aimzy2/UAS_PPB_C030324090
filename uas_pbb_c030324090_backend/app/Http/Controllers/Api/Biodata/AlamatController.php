<?php

namespace App\Http\Controllers\Api\Biodata;

use App\Http\Controllers\Controller;
use App\Http\Requests\Biodata\AlamatRequest;
use App\Models\PendaftarAlamat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AlamatController extends Controller
{
    use BiodataHelpers;

    public function show(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $request->user()->alamat,
        ]);
    }

    public function update(AlamatRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($locked = $this->checkVerificationLock($user)) {
            return $locked;
        }

        $existing = $user->alamat;
        $oldData  = $existing ? $existing->only(array_keys($request->validated())) : [];

        $alamat = PendaftarAlamat::updateOrCreate(
            ['user_id' => $user->id],
            $request->validated()
        );

        $this->logActivity($user, 'alamat', $oldData, $request->validated());

        return response()->json([
            'message' => 'Data alamat berhasil disimpan.',
            'data'    => $alamat->fresh(),
        ]);
    }
}
