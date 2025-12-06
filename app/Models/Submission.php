<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','nama_kegiatan','nomor','divisi','file_path','file_name','catatan_pengaju',
        'routing_slip','surat_tugas','pembebanan','rab','rincian_kuitansi','spby',
        'kuitansi_pembebanan','rencana_kebutuhan_dana','bukti_potong_pajak','surat_permohonan',
        'kak','sinopsis_treatment','disposisi_kepala','sppd','laporan_perjalanan',
        'laporan_kegiatan','foto_kegiatan','bukti_bbm','status','catatan_verifikator','verified_by'
    ];

    protected $casts = [
        'routing_slip' => 'boolean',
        'surat_tugas' => 'boolean',
        // ... semua 18 checklist jadi boolean
    ];

    public function pengaju() { return $this->belongsTo(User::class, 'user_id'); }
    public function verifikator() { return $this->belongsTo(User::class, 'verified_by'); }

    public function isComplete()
    {
    return $this->routing_slip && $this->surat_tugas && $this->pembebanan && 
            $this->rab && $this->rincian_kuitansi && $this->spby && 
            $this->kuitansi_pembebanan && $this->rencana_kebutuhan_dana && 
            $this->bukti_potong_pajak && $this->surat_permohonan && 
            $this->kak && $this->sinopsis_treatment && $this->disposisi_kepala && 
            $this->sppd && $this->laporan_perjalanan && $this->laporan_kegiatan && 
            $this->foto_kegiatan && $this->bukti_bbm;
    }   
}
