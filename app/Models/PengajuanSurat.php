<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanSurat extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_surat';

    protected $fillable = [
        'nomor_surat',
        'user_id',
        'jenis_surat',
        'keperluan',
        'keterangan',
        'status',
        'catatan_admin',
        'tanggal_disetujui',
        'disetujui_oleh',
    ];

    protected $casts = [
        'tanggal_disetujui' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($surat) {
            if (empty($surat->nomor_surat)) {
                $surat->nomor_surat = self::generateNomorSurat();
            }
        });
    }

    public static function generateNomorSurat(): string
    {
        $lastSurat = self::whereYear('created_at', date('Y'))->latest()->first();
        $number = $lastSurat ? (int)substr($lastSurat->nomor_surat, 0, 4) + 1 : 1;
        return sprintf('%04d/RT-RW/%s/%s', $number, strtoupper(date('M')), date('Y'));
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function getJenisSuratLabel(): string
    {
        return match($this->jenis_surat) {
            'domisili' => 'Surat Domisili',
            'pengantar' => 'Surat Pengantar RT/RW',
            'keterangan_lainnya' => 'Surat Keterangan Lainnya',
            default => $this->jenis_surat,
        };
    }
}
