<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Verifikasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'pengajuan_id',
        'keuangan_id',
        'checklist',
    ];

    protected $casts = [
        'checklist' => 'array',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function keuangan()
    {
        return $this->belongsTo(User::class, 'keuangan_id');
    }
}
