<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanKeuangan extends Model
{
    use HasFactory;

    protected $table = 'laporan_keuangan';

    protected $fillable = [
        'judul',
        'periode',
        'bulan',
        'tahun',
        'saldo_awal',
        'pemasukan',
        'pengeluaran',
        'saldo_akhir',
        'keterangan',
        'file_lampiran',
        'created_by',
    ];

    protected $casts = [
        'saldo_awal' => 'decimal:2',
        'pemasukan' => 'decimal:2',
        'pengeluaran' => 'decimal:2',
        'saldo_akhir' => 'decimal:2',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getNamaBulan(): string
    {
        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        return $bulanIndo[$this->bulan] ?? '';
    }
}
