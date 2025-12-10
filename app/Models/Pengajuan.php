<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    // INI YANG HARUS DITAMBAH / DIPERBAIKI
    protected $fillable = [
        'user_id',
        'nama_kegiatan',
        'divisi',
        'file_pdf',
        'status',
        'keterangan',
    ];

    // Relasi ke User (pembuat pengajuan)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Verifikasi
    public function verifikasi()
    {
        return $this->hasOne(Verifikasi::class);
    }
}