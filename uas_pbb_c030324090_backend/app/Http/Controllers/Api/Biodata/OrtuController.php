<?php

namespace App\Http\Controllers\Api\Biodata;

use App\Http\Controllers\Controller;
use App\Http\Requests\Biodata\OrtuRequest;
use App\Models\PendaftarOrtu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrtuController extends Controller
{
    use BiodataHelpers;

    public function show(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $request->user()->ortu,
        ]);
    }

    public function update(OrtuRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($locked = $this->checkVerificationLock($user)) {
            return $locked;
        }

        $existing = $user->ortu;
        $oldData  = $existing ? $existing->only(array_keys($request->validated())) : [];

        $ortu = PendaftarOrtu::updateOrCreate(
            ['user_id' => $user->id],
            $request->validated()
        );

        $this->logActivity($user, 'ortu', $oldData, $request->validated());

        return response()->json([
            'message' => 'Data orang tua berhasil disimpan.',
            'data'    => $ortu->fresh(),
        ]);
    }
}
