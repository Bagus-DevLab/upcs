<?php

namespace App\Http\Controllers;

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
        $jenisBuahs = JenisBuah::orderBy('nama')->get();

        return view('riwayat.index', compact('pemeriksaans', 'jenisBuahs'));
    }
}
