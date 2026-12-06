<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';
    protected $primaryKey = 'id';
    protected $fillable = ['nama', 'gambar', 'kontak', 'tahun_ajaran', 'jadwal_aktif', 'tanggal_buka', 'tanggal_tutup', 'keterangan'];
    protected $casts = [
        'jadwal_aktif' => 'boolean',
        'tanggal_buka' => 'datetime',
        'tanggal_tutup' => 'datetime',
    ];

    public static function isSedangBuka(): ?self
    {
        $spmb = self::first();
        $sekarang = now();

        if (
            $spmb &&
            $spmb->jadwal_aktif &&
            $spmb->tanggal_buka &&
            $spmb->tanggal_tutup &&
            $sekarang->between($spmb->tanggal_buka, $spmb->tanggal_tutup)
        ) {
            return $spmb;
        }

        return null;
    }
}
