<?php

namespace App\Models;

use Database\Factories\PendaftarOrtuFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftarOrtu extends Model
{
    /** @use HasFactory<PendaftarOrtuFactory> */
    use HasFactory;

    protected $table = 'pendaftar_ortu';

    protected $fillable = [
        'user_id',
        'nama_ayah',
        'nama_ibu',
        'pekerjaan_ayah',
        'pekerjaan_ibu',
        'penghasilan',
        'no_hp_wali',
    ];

    protected function casts(): array
    {
        return [
            'penghasilan' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
