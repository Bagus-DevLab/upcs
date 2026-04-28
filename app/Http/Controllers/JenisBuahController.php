<?php

namespace App\Http\Controllers;

use App\Models\JenisBuah;
use Illuminate\Http\Request;

class JenisBuahController extends Controller
{
    public function index()
    {
        $jenisBuahs = JenisBuah::withCount('pemeriksaans')->latest()->get();
        return view('jenis-buah.index', compact('jenisBuahs'));
    }

    public function create()
    {
        return view('jenis-buah.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:jenis_buahs,nama',
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        JenisBuah::create($validated);

        return redirect()->route('jenis-buah.index')
            ->with('success', 'Jenis buah berhasil ditambahkan!');
    }

    public function edit(JenisBuah $jenisBuah)
    {
        return view('jenis-buah.edit', compact('jenisBuah'));
    }

    public function update(Request $request, JenisBuah $jenisBuah)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:jenis_buahs,nama,' . $jenisBuah->id,
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        $jenisBuah->update($validated);

        return redirect()->route('jenis-buah.index')
            ->with('success', 'Jenis buah berhasil diperbarui!');
    }

    public function destroy(JenisBuah $jenisBuah)
    {
        $jenisBuah->delete();

        return redirect()->route('jenis-buah.index')
            ->with('success', 'Jenis buah berhasil dihapus!');
    }
}
