<?php

namespace App\Http\Controllers;

use App\Models\Pemeriksaan;
use Illuminate\Http\Request;

class ModelAiController extends Controller
{
    public function index()
    {
        $totalPrediksi = Pemeriksaan::count();
        $rataAkurasi = round(Pemeriksaan::avg('akurasi_model') ?? 0, 1);
        $akurasiTertinggi = round(Pemeriksaan::max('akurasi_model') ?? 0, 1);
        $akurasiTerendah = round(Pemeriksaan::min('akurasi_model') ?? 0, 1);
        $totalLayak = Pemeriksaan::where('hasil_deteksi', true)->count();
        $totalTidakLayak = Pemeriksaan::where('hasil_deteksi', false)->count();
        $rataSkor = round(Pemeriksaan::avg('skor_kualitas') ?? 0, 1);

        // Distribusi akurasi
        $distribusiAkurasi = [
            '80-85%' => Pemeriksaan::whereBetween('akurasi_model', [80, 85])->count(),
            '85-90%' => Pemeriksaan::whereBetween('akurasi_model', [85, 90])->count(),
            '90-95%' => Pemeriksaan::whereBetween('akurasi_model', [90, 95])->count(),
            '95-100%' => Pemeriksaan::whereBetween('akurasi_model', [95, 100])->count(),
        ];

        return view('model-ai.index', compact(
            'totalPrediksi',
            'rataAkurasi',
            'akurasiTertinggi',
            'akurasiTerendah',
            'totalLayak',
            'totalTidakLayak',
            'rataSkor',
            'distribusiAkurasi'
        ));
    }
}
