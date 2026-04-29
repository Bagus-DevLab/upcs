<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JenisBuah;
use App\Models\Pemeriksaan;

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
        $pemeriksaanTerakhir = Pemeriksaan::with('jenisBuah', 'user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'tanggal' => $p->created_at->format('Y-m-d H:i:s'),
                    'jenis_buah' => $p->jenisBuah->nama,
                    'tingkat_kematangan' => $p->tingkat_kematangan,
                    'label_kematangan' => $p->label_kematangan,
                    'skor_kualitas' => $p->skor_kualitas,
                    'hasil_deteksi' => $p->hasil_deteksi,
                    'label_hasil' => $p->label_hasil,
                    'user' => $p->user->name,
                ];
            });

        // Statistik per jenis buah
        $statistikPerBuah = JenisBuah::withCount('pemeriksaans')
            ->get()
            ->map(function ($buah) {
                return [
                    'id' => $buah->id,
                    'nama' => $buah->nama,
                    'total_pemeriksaan' => $buah->pemeriksaans_count,
                    'layak' => $buah->pemeriksaans()->where('hasil_deteksi', true)->count(),
                    'tidak_layak' => $buah->pemeriksaans()->where('hasil_deteksi', false)->count(),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data dashboard berhasil diambil',
            'data' => [
                'statistik' => [
                    'total_jenis_buah' => $totalJenisBuah,
                    'total_pemeriksaan' => $totalPemeriksaan,
                    'total_layak' => $totalLayak,
                    'total_tidak_layak' => $totalTidakLayak,
                    'persen_layak' => $persenLayak,
                    'persen_tidak_layak' => $persenTidakLayak,
                    'rata_akurasi' => $rataAkurasi,
                ],
                'distribusi_kematangan' => $distribusiKematangan,
                'pemeriksaan_terakhir' => $pemeriksaanTerakhir,
                'statistik_per_buah' => $statistikPerBuah,
            ],
        ]);
    }
}
