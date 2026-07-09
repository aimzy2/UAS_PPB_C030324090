<?php

namespace App\Models;

use Database\Factories\PendaftarAlamatFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftarAlamat extends Model
{
    /** @use HasFactory<PendaftarAlamatFactory> */
    use HasFactory;

    protected $table = 'pendaftar_alamat';

    protected $fillable = [
        'user_id',
        'alamat_lengkap',
        'rt_rw',
        'kecamatan',
        'kabupaten_kota',
        'provinsi',
        'kode_pos',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
