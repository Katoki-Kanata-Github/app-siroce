<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Folder extends Model
{
    use HasFactory;

    protected $fillable = ['rak_id', 'name'];

    public function rak(): BelongsTo
    {
        return $this->belongsTo(Rak::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }
}
