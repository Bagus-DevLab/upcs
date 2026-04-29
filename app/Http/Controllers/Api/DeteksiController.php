<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JenisBuah;
use App\Models\Pemeriksaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeteksiController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_buah_id' => 'required|exists:jenis_buahs,id',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'warna_r' => 'required|integer|min:0|max:255',
            'warna_g' => 'required|integer|min:0|max:255',
            'warna_b' => 'required|integer|min:0|max:255',
            'panjang' => 'required|numeric|min:0.1|max:100',
            'diameter' => 'required|numeric|min:0.1|max:100',
            'area' => 'required|numeric|min:1|max:100000',
            'tingkat_kematangan' => 'required|integer|in:1,2,3',
            'tekstur' => 'required|in:baik,buruk',
            'catatan' => 'nullable|string|max:1000',
        ]);

        // Handle upload gambar
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('buah-images', 'public');
        }

        // Hitung kualitas dengan logika rule-based
        $hasilDeteksi = $this->hitungKualitas($validated);

        $pemeriksaan = Pemeriksaan::create([
            'user_id' => Auth::id(),
            'jenis_buah_id' => $validated['jenis_buah_id'],
            'gambar' => $gambarPath,
            'warna_r' => $validated['warna_r'],
            'warna_g' => $validated['warna_g'],
            'warna_b' => $validated['warna_b'],
            'panjang' => $validated['panjang'],
            'diameter' => $validated['diameter'],
            'area' => $validated['area'],
            'tingkat_kematangan' => $validated['tingkat_kematangan'],
            'tekstur' => $validated['tekstur'],
            'hasil_deteksi' => $hasilDeteksi['layak'],
            'skor_kualitas' => $hasilDeteksi['skor'],
            'akurasi_model' => $hasilDeteksi['akurasi'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        $pemeriksaan->load('jenisBuah', 'user');

        return response()->json([
            'success' => true,
            'message' => 'Deteksi kualitas buah berhasil dilakukan',
            'data' => [
                'id' => $pemeriksaan->id,
                'jenis_buah' => $pemeriksaan->jenisBuah->nama,
                'gambar_url' => $pemeriksaan->gambar ? asset('storage/' . $pemeriksaan->gambar) : null,
                'warna' => [
                    'r' => $pemeriksaan->warna_r,
                    'g' => $pemeriksaan->warna_g,
                    'b' => $pemeriksaan->warna_b,
                    'rgb' => $pemeriksaan->warna_rgb,
                ],
                'ukuran' => [
                    'panjang' => $pemeriksaan->panjang,
                    'diameter' => $pemeriksaan->diameter,
                    'area' => $pemeriksaan->area,
                ],
                'tingkat_kematangan' => $pemeriksaan->tingkat_kematangan,
                'label_kematangan' => $pemeriksaan->label_kematangan,
                'tekstur' => $pemeriksaan->tekstur,
                'hasil_deteksi' => $pemeriksaan->hasil_deteksi,
                'label_hasil' => $pemeriksaan->label_hasil,
                'skor_kualitas' => $pemeriksaan->skor_kualitas,
                'akurasi_model' => $pemeriksaan->akurasi_model,
                'catatan' => $pemeriksaan->catatan,
                'user' => $pemeriksaan->user->name,
                'created_at' => $pemeriksaan->created_at->format('Y-m-d H:i:s'),
            ],
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Pemeriksaan $deteksi)
    {
        $deteksi->load('jenisBuah', 'user');

        return response()->json([
            'success' => true,
            'message' => 'Detail hasil deteksi berhasil diambil',
            'data' => [
                'id' => $deteksi->id,
                'jenis_buah' => [
                    'id' => $deteksi->jenisBuah->id,
                    'nama' => $deteksi->jenisBuah->nama,
                ],
                'gambar_url' => $deteksi->gambar ? asset('storage/' . $deteksi->gambar) : null,
                'warna' => [
                    'r' => $deteksi->warna_r,
                    'g' => $deteksi->warna_g,
                    'b' => $deteksi->warna_b,
                    'rgb' => $deteksi->warna_rgb,
                ],
                'ukuran' => [
                    'panjang' => $deteksi->panjang,
                    'diameter' => $deteksi->diameter,
                    'area' => $deteksi->area,
                ],
                'tingkat_kematangan' => $deteksi->tingkat_kematangan,
                'label_kematangan' => $deteksi->label_kematangan,
                'tekstur' => $deteksi->tekstur,
                'hasil_deteksi' => $deteksi->hasil_deteksi,
                'label_hasil' => $deteksi->label_hasil,
                'skor_kualitas' => $deteksi->skor_kualitas,
                'akurasi_model' => $deteksi->akurasi_model,
                'catatan' => $deteksi->catatan,
                'user' => [
                    'id' => $deteksi->user->id,
                    'name' => $deteksi->user->name,
                ],
                'created_at' => $deteksi->created_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Logika rule-based untuk menentukan kualitas buah
     */
    private function hitungKualitas(array $data): array
    {
        $skor = 0;

        // 1. Tingkat Kematangan (bobot 30%)
        $skorKematangan = match ((int) $data['tingkat_kematangan']) {
            3 => 30,  // matang = skor penuh
            2 => 20,  // setengah matang
            1 => 5,   // mentah
            default => 0,
        };
        $skor += $skorKematangan;

        // 2. Tekstur (bobot 25%)
        $skorTekstur = $data['tekstur'] === 'baik' ? 25 : 5;
        $skor += $skorTekstur;

        // 3. Warna / Kecerahan RGB (bobot 25%)
        $r = (int) $data['warna_r'];
        $g = (int) $data['warna_g'];
        $b = (int) $data['warna_b'];
        $kecerahan = ($r + $g + $b) / 3;

        if ($kecerahan >= 150) {
            $skorWarna = 25;
        } elseif ($kecerahan >= 100) {
            $skorWarna = 18;
        } elseif ($kecerahan >= 60) {
            $skorWarna = 10;
        } else {
            $skorWarna = 3;
        }
        $skor += $skorWarna;

        // 4. Ukuran - proporsionalitas (bobot 20%)
        $panjang = (float) $data['panjang'];
        $diameter = (float) $data['diameter'];
        $area = (float) $data['area'];

        if ($panjang >= 2 && $diameter >= 1 && $area >= 100) {
            $rasio = $panjang / max($diameter, 0.1);
            if ($rasio >= 0.5 && $rasio <= 10) {
                $skorUkuran = 20;
            } else {
                $skorUkuran = 10;
            }
        } else {
            $skorUkuran = 5;
        }
        $skor += $skorUkuran;

        // Tentukan layak/tidak layak (threshold: 60)
        $layak = $skor >= 60;

        // Simulasi akurasi model (75% - 95%)
        $akurasi = 75 + ($skor / 100) * 20;
        $akurasi = min(95, round($akurasi, 1));

        return [
            'skor' => round($skor, 1),
            'layak' => $layak,
            'akurasi' => $akurasi,
        ];
    }
}
