<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemeriksaan extends Model
{
    use HasFactory;

    protected $table = 'pemeriksaans';

    protected $fillable = [
        'user_id',
        'jenis_buah_id',
        'gambar',
        'warna_r',
        'warna_g',
        'warna_b',
        'panjang',
        'diameter',
        'area',
        'tingkat_kematangan',
        'tekstur',
        'hasil_deteksi',
        'skor_kualitas',
        'akurasi_model',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'hasil_deteksi' => 'boolean',
            'warna_r' => 'integer',
            'warna_g' => 'integer',
            'warna_b' => 'integer',
            'panjang' => 'float',
            'diameter' => 'float',
            'area' => 'float',
            'skor_kualitas' => 'float',
            'akurasi_model' => 'float',
            'tingkat_kematangan' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jenisBuah(): BelongsTo
    {
        return $this->belongsTo(JenisBuah::class);
    }

    /**
     * Label tingkat kematangan
     */
    public function getLabelKematanganAttribute(): string
    {
        return match ($this->tingkat_kematangan) {
            1 => 'Mentah',
            2 => 'Setengah Matang',
            3 => 'Matang',
            default => 'Tidak Diketahui',
        };
    }

    /**
     * Label hasil deteksi
     */
    public function getLabelHasilAttribute(): string
    {
        return $this->hasil_deteksi ? 'Layak' : 'Tidak Layak';
    }

    /**
     * Warna RGB sebagai string
     */
    public function getWarnaRgbAttribute(): string
    {
        return "rgb({$this->warna_r}, {$this->warna_g}, {$this->warna_b})";
    }
}
