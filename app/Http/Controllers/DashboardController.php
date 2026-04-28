<?php

namespace App\Http\Controllers;

use App\Models\JenisBuah;
use App\Models\Pemeriksaan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalJenisBuah = JenisBuah::count();
        $totalPemeriksaan = Pemeriksaan::count();
        $totalLayak = Pemeriksaan::where('hasil_deteksi', true)->count();
        $totalTidakLayak = Pemeriksaan::where('hasil_deteksi', false)->count();
        $persenLayak = $totalPemeriksaan > 0 ? round(($totalLayak / $totalPemeriksaan) * 100, 1) : 0;
        $persenTidakLayak = $totalPemeriksaan > 0 ? round(($totalTidakLayak / $totalPemeriksaan) * 100, 1) : 0;
        $rataAkurasi = round(Pemeriksaan::avg('akurasi_model') ?? 0, 1);

        // Distribusi kematangan
        $distribusiKematangan = [
            'mentah' => Pemeriksaan::where('tingkat_kematangan', 1)->count(),
            'setengah_matang' => Pemeriksaan::where('tingkat_kematangan', 2)->count(),
            'matang' => Pemeriksaan::where('tingkat_kematangan', 3)->count(),
        ];

        // 5 pemeriksaan terakhir
        $pemeriksaanTerakhir = Pemeriksaan::with('jenisBuah')
            ->latest()
            ->take(5)
            ->get();

        // Statistik per jenis buah
        $statistikPerBuah = JenisBuah::withCount('pemeriksaans')
            ->get()
            ->map(function ($buah) {
                $buah->layak_count = $buah->pemeriksaans()->where('hasil_deteksi', true)->count();
                $buah->tidak_layak_count = $buah->pemeriksaans()->where('hasil_deteksi', false)->count();
                return $buah;
            });

        return view('dashboard', compact(
            'totalJenisBuah',
            'totalPemeriksaan',
            'totalLayak',
            'totalTidakLayak',
            'persenLayak',
            'persenTidakLayak',
            'rataAkurasi',
            'distribusiKematangan',
            'pemeriksaanTerakhir',
            'statistikPerBuah'
        ));
    }
}
