<?php

namespace App\Models;

use Database\Factories\PendaftarBiayaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftarBiaya extends Model
{
    /** @use HasFactory<PendaftarBiayaFactory> */
    use HasFactory;

    protected $table = 'pendaftar_biaya';

    protected $fillable = [
        'user_id',
        'rencana_tinggal',
        'estimasi_biaya',
    ];

    protected function casts(): array
    {
        return [
            'estimasi_biaya' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
