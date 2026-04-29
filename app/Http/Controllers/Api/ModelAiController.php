<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pemeriksaan;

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

        return response()->json([
            'success' => true,
            'message' => 'Data model AI/ML berhasil diambil',
            'data' => [
                'model_info' => [
                    'nama' => 'FruitQuality AI Model',
                    'versi' => '1.0.0',
                    'tipe' => 'Rule-Based Classification System',
                    'deskripsi' => 'Model deteksi kualitas buah menggunakan pendekatan rule-based classification dengan pembobotan multi-variabel.',
                ],
                'statistik_performa' => [
                    'total_prediksi' => $totalPrediksi,
                    'rata_akurasi' => $rataAkurasi,
                    'akurasi_tertinggi' => $akurasiTertinggi,
                    'akurasi_terendah' => $akurasiTerendah,
                    'rata_skor_kualitas' => $rataSkor,
                ],
                'distribusi_hasil' => [
                    'layak' => $totalLayak,
                    'tidak_layak' => $totalTidakLayak,
                    'persen_layak' => $totalPrediksi > 0 ? round(($totalLayak / $totalPrediksi) * 100, 1) : 0,
                    'persen_tidak_layak' => $totalPrediksi > 0 ? round(($totalTidakLayak / $totalPrediksi) * 100, 1) : 0,
                ],
                'distribusi_akurasi' => $distribusiAkurasi,
                'pembobotan' => [
                    'tingkat_kematangan' => '30%',
                    'tekstur' => '25%',
                    'warna_kecerahan' => '25%',
                    'ukuran_proporsionalitas' => '20%',
                ],
                'threshold' => [
                    'skor_layak' => '≥ 60',
                    'skor_tidak_layak' => '< 60',
                ],
            ],
        ]);
    }
}
