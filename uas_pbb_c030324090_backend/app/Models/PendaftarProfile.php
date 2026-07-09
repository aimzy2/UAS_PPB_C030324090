<?php

namespace App\Models;

use Database\Factories\PendaftarProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftarProfile extends Model
{
    /** @use HasFactory<PendaftarProfileFactory> */
    use HasFactory;

    protected $table = 'pendaftar_profile';

    protected $fillable = [
        'user_id',
        'no_pendaftaran',
        'nisn',
        'nama',
        'nik',
        'npwp',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'jenis_kelamin',
        'golongan_darah',
        'no_hp',
        'status_verifikasi',
        'catatan_verifikasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    // Auto-generate no_pendaftaran on creating
    protected static function booted(): void
    {
        static::creating(function (PendaftarProfile $profile) {
            if (empty($profile->no_pendaftaran)) {
                $profile->no_pendaftaran = self::generateNoPendaftaran();
            }
        });
    }

    public static function generateNoPendaftaran(): string
    {
        $year = date('Y');
        $prefix = "PMB-{$year}-";

        $lastRecord = self::where('no_pendaftaran', 'like', "{$prefix}%")
            ->orderBy('no_pendaftaran', 'desc')
            ->first();

        if ($lastRecord) {
            $lastNumber = (int) substr($lastRecord->no_pendaftaran, -5);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 5, '0', STR_PAD_LEFT);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
