<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JenisBuah;
use Illuminate\Http\Request;

class JenisBuahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jenisBuahs = JenisBuah::withCount('pemeriksaans')->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Data jenis buah berhasil diambil',
            'data' => $jenisBuahs->map(function ($buah) {
                return [
                    'id' => $buah->id,
                    'nama' => $buah->nama,
                    'deskripsi' => $buah->deskripsi,
                    'jumlah_pemeriksaan' => $buah->pemeriksaans_count,
                    'created_at' => $buah->created_at->format('Y-m-d H:i:s'),
                ];
            }),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:jenis_buahs,nama',
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        $jenisBuah = JenisBuah::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Jenis buah berhasil ditambahkan',
            'data' => [
                'id' => $jenisBuah->id,
                'nama' => $jenisBuah->nama,
                'deskripsi' => $jenisBuah->deskripsi,
                'created_at' => $jenisBuah->created_at->format('Y-m-d H:i:s'),
            ],
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(JenisBuah $jenisBuah)
    {
        $jenisBuah->loadCount('pemeriksaans');
        $jenisBuah->load(['pemeriksaans' => function ($query) {
            $query->latest()->take(5);
        }]);

        return response()->json([
            'success' => true,
            'message' => 'Detail jenis buah berhasil diambil',
            'data' => [
                'id' => $jenisBuah->id,
                'nama' => $jenisBuah->nama,
                'deskripsi' => $jenisBuah->deskripsi,
                'jumlah_pemeriksaan' => $jenisBuah->pemeriksaans_count,
                'created_at' => $jenisBuah->created_at->format('Y-m-d H:i:s'),
                'pemeriksaan_terakhir' => $jenisBuah->pemeriksaans->map(function ($p) {
                    return [
                        'id' => $p->id,
                        'tanggal' => $p->created_at->format('Y-m-d H:i:s'),
                        'hasil_deteksi' => $p->hasil_deteksi,
                        'label_hasil' => $p->label_hasil,
                        'skor_kualitas' => $p->skor_kualitas,
                    ];
                }),
            ],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JenisBuah $jenisBuah)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:jenis_buahs,nama,' . $jenisBuah->id,
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        $jenisBuah->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Jenis buah berhasil diperbarui',
            'data' => [
                'id' => $jenisBuah->id,
                'nama' => $jenisBuah->nama,
                'deskripsi' => $jenisBuah->deskripsi,
                'updated_at' => $jenisBuah->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JenisBuah $jenisBuah)
    {
        $nama = $jenisBuah->nama;
        $jenisBuah->delete();

        return response()->json([
            'success' => true,
            'message' => "Jenis buah '{$nama}' berhasil dihapus",
        ]);
    }
}
