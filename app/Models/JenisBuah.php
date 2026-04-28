<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisBuah extends Model
{
    use HasFactory;

    protected $table = 'jenis_buahs';

    protected $fillable = [
        'nama',
        'deskripsi',
    ];

    public function pemeriksaans(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class);
    }
}
