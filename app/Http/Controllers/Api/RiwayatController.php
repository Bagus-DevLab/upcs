<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JenisBuah;
use App\Models\Pemeriksaan;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $query = Pemeriksaan::with('jenisBuah', 'user')->latest();

        // Filter berdasarkan jenis buah
        if ($request->filled('jenis_buah_id')) {
            $query->where('jenis_buah_id', $request->jenis_buah_id);
        }

        // Filter berdasarkan hasil deteksi
        if ($request->filled('hasil')) {
            $query->where('hasil_deteksi', $request->hasil);
        }

        // Filter berdasarkan tingkat kematangan
        if ($request->filled('kematangan')) {
            $query->where('tingkat_kematangan', $request->kematangan);
        }

        $pemeriksaans = $query->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Data riwayat pemeriksaan berhasil diambil',
            'data' => [
                'current_page' => $pemeriksaans->currentPage(),
                'data' => $pemeriksaans->map(function ($p) {
                    return [
                        'id' => $p->id,
                        'tanggal' => $p->created_at->format('Y-m-d H:i:s'),
                        'jenis_buah' => $p->jenisBuah->nama,
                        'tingkat_kematangan' => $p->tingkat_kematangan,
                        'label_kematangan' => $p->label_kematangan,
                        'warna' => [
                            'r' => $p->warna_r,
                            'g' => $p->warna_g,
                            'b' => $p->warna_b,
                            'rgb' => $p->warna_rgb,
                        ],
                        'ukuran' => [
                            'panjang' => $p->panjang,
                            'diameter' => $p->diameter,
                            'area' => $p->area,
                        ],
                        'tekstur' => $p->tekstur,
                        'skor_kualitas' => $p->skor_kualitas,
                        'akurasi_model' => $p->akurasi_model,
                        'hasil_deteksi' => $p->hasil_deteksi,
                        'label_hasil' => $p->label_hasil,
                        'user' => $p->user->name,
                    ];
                }),
                'first_page_url' => $pemeriksaans->url(1),
                'from' => $pemeriksaans->firstItem(),
                'last_page' => $pemeriksaans->lastPage(),
                'last_page_url' => $pemeriksaans->url($pemeriksaans->lastPage()),
                'next_page_url' => $pemeriksaans->nextPageUrl(),
                'path' => $pemeriksaans->path(),
                'per_page' => $pemeriksaans->perPage(),
                'prev_page_url' => $pemeriksaans->previousPageUrl(),
                'to' => $pemeriksaans->lastItem(),
                'total' => $pemeriksaans->total(),
            ],
        ]);
    }
}
