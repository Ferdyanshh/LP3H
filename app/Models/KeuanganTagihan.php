<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeuanganTagihan extends Model
{
    use HasFactory;

    protected $table = 'keuangan_tagihan';

    protected $fillable = [
        'nomor_invoice',
        'tanggal_invoice',
        'nama_pu',
        'nama_pendamping',
        'total_tagihan',
        'status_sihalal',
        'status_coe',
        'tanggal_masuk_lp3h',
        'jumlah_masuk_lp3h',
        'jumlah_sh',
        'tahun',
        'status_fee_pendamping',
        'tanggal_transfer_pendamping',
        'nominal_fee_pendamping',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_invoice' => 'date',
        'tanggal_masuk_lp3h' => 'date',
        'tanggal_transfer_pendamping' => 'date',
        'total_tagihan' => 'float',
        'jumlah_masuk_lp3h' => 'float',
        'nominal_fee_pendamping' => 'float',
        'jumlah_sh' => 'integer',
        'tahun' => 'integer',
    ];

    /**
     * Hitung otomatis estimasi nilai saat input/simpan
     */
    public static function estimasiNetLembaga(int $jumlahSh): float
    {
        return round($jumlahSh * 22073, 2);
    }

    public static function estimasiTotalTagihan(int $jumlahSh): float
    {
        return round($jumlahSh * 175000, 2);
    }

    public static function estimasiFeePendamping(int $jumlahSh): float
    {
        return round($jumlahSh * 150000, 2);
    }
}
