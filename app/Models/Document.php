<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'folder_id',
        'title',
        'description',
        'file_path',
        'file_name',
        'file_size',
        'kode_klasifikasi',
        'indeks1',
        'indeks2',
        'no_item',
        'uraian',
        'realisasi_anggaran',
        'tanggal_terima',
        'tingkat_pertimbangan',
        'jumlah_halaman',
        'nomor_spm',
        'nomor_sp2d',
        'nilai_sp2d',
        'unit_pengolah_arsip',
        'retensi_aktif',
        'retensi_inaktif',
        'nasib_akhir_arsip',
        'klasifikasi_keamanan',
        'status',
        'jenis_rak',
        'keterangan',
        'uploaded_by'
    ];

    protected $casts = [
        'tanggal_terima' => 'date',
    ];

    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
