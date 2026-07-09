<?php

namespace App\Models;

use Database\Factories\PendaftarSekolahFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftarSekolah extends Model
{
    /** @use HasFactory<PendaftarSekolahFactory> */
    use HasFactory;

    protected $table = 'pendaftar_sekolah';

    protected $fillable = [
        'user_id',
        'asal_sekolah',
        'jurusan',
        'tahun_lulus',
        'nilai_rata_rata',
    ];

    protected function casts(): array
    {
        return [
            'tahun_lulus' => 'integer',
            'nilai_rata_rata' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
