<?php

namespace Database\Seeders;

use App\Models\JenisBuah;
use App\Models\Pemeriksaan;
use App\Models\User;
use Illuminate\Database\Seeder;

class PemeriksaanSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $jenisBuahs = JenisBuah::all();

        // Data pemeriksaan dummy yang realistis
        $dataPemeriksaan = [
            // Apel - layak
            ['jenis' => 'Apel', 'r' => 200, 'g' => 50, 'b' => 50, 'panjang' => 7.5, 'diameter' => 8.0, 'area' => 5024, 'kematangan' => 3, 'tekstur' => 'baik', 'hasil' => true, 'skor' => 88.5, 'akurasi' => 92.3],
            // Apel - tidak layak
            ['jenis' => 'Apel', 'r' => 80, 'g' => 100, 'b' => 40, 'panjang' => 5.0, 'diameter' => 4.5, 'area' => 1590, 'kematangan' => 1, 'tekstur' => 'buruk', 'hasil' => false, 'skor' => 25.0, 'akurasi' => 89.1],
            // Mangga - layak
            ['jenis' => 'Mangga', 'r' => 255, 'g' => 200, 'b' => 0, 'panjang' => 12.0, 'diameter' => 8.5, 'area' => 8010, 'kematangan' => 3, 'tekstur' => 'baik', 'hasil' => true, 'skor' => 95.0, 'akurasi' => 94.7],
            // Mangga - setengah matang
            ['jenis' => 'Mangga', 'r' => 180, 'g' => 200, 'b' => 50, 'panjang' => 10.0, 'diameter' => 7.0, 'area' => 5500, 'kematangan' => 2, 'tekstur' => 'baik', 'hasil' => true, 'skor' => 72.0, 'akurasi' => 88.5],
            // Jeruk - layak
            ['jenis' => 'Jeruk', 'r' => 255, 'g' => 165, 'b' => 0, 'panjang' => 7.0, 'diameter' => 7.5, 'area' => 4415, 'kematangan' => 3, 'tekstur' => 'baik', 'hasil' => true, 'skor' => 91.0, 'akurasi' => 93.2],
            // Jeruk - tidak layak
            ['jenis' => 'Jeruk', 'r' => 100, 'g' => 120, 'b' => 30, 'panjang' => 5.5, 'diameter' => 5.0, 'area' => 1960, 'kematangan' => 1, 'tekstur' => 'buruk', 'hasil' => false, 'skor' => 20.0, 'akurasi' => 87.0],
            // Pisang - layak
            ['jenis' => 'Pisang', 'r' => 255, 'g' => 225, 'b' => 50, 'panjang' => 18.0, 'diameter' => 3.5, 'area' => 4950, 'kematangan' => 3, 'tekstur' => 'baik', 'hasil' => true, 'skor' => 85.0, 'akurasi' => 91.8],
            // Pisang - mentah
            ['jenis' => 'Pisang', 'r' => 100, 'g' => 180, 'b' => 50, 'panjang' => 15.0, 'diameter' => 3.0, 'area' => 3530, 'kematangan' => 1, 'tekstur' => 'baik', 'hasil' => false, 'skor' => 40.0, 'akurasi' => 86.5],
            // Anggur - layak
            ['jenis' => 'Anggur', 'r' => 100, 'g' => 0, 'b' => 130, 'panjang' => 2.0, 'diameter' => 1.8, 'area' => 254, 'kematangan' => 3, 'tekstur' => 'baik', 'hasil' => true, 'skor' => 90.0, 'akurasi' => 93.5],
            // Semangka - layak
            ['jenis' => 'Semangka', 'r' => 220, 'g' => 20, 'b' => 60, 'panjang' => 30.0, 'diameter' => 25.0, 'area' => 49087, 'kematangan' => 3, 'tekstur' => 'baik', 'hasil' => true, 'skor' => 93.0, 'akurasi' => 95.0],
            // Semangka - tidak layak
            ['jenis' => 'Semangka', 'r' => 180, 'g' => 150, 'b' => 150, 'panjang' => 20.0, 'diameter' => 18.0, 'area' => 25434, 'kematangan' => 1, 'tekstur' => 'buruk', 'hasil' => false, 'skor' => 18.0, 'akurasi' => 84.2],
            // Strawberry - layak
            ['jenis' => 'Strawberry', 'r' => 220, 'g' => 30, 'b' => 50, 'panjang' => 4.0, 'diameter' => 3.0, 'area' => 706, 'kematangan' => 3, 'tekstur' => 'baik', 'hasil' => true, 'skor' => 87.0, 'akurasi' => 90.8],
            // Pepaya - layak
            ['jenis' => 'Pepaya', 'r' => 255, 'g' => 150, 'b' => 50, 'panjang' => 25.0, 'diameter' => 12.0, 'area' => 23562, 'kematangan' => 3, 'tekstur' => 'baik', 'hasil' => true, 'skor' => 89.0, 'akurasi' => 91.5],
            // Pepaya - setengah matang
            ['jenis' => 'Pepaya', 'r' => 200, 'g' => 180, 'b' => 80, 'panjang' => 22.0, 'diameter' => 10.0, 'area' => 17278, 'kematangan' => 2, 'tekstur' => 'baik', 'hasil' => true, 'skor' => 68.0, 'akurasi' => 87.3],
            // Nanas - layak
            ['jenis' => 'Nanas', 'r' => 240, 'g' => 200, 'b' => 50, 'panjang' => 20.0, 'diameter' => 12.0, 'area' => 18850, 'kematangan' => 3, 'tekstur' => 'baik', 'hasil' => true, 'skor' => 86.0, 'akurasi' => 90.2],
            // Nanas - tidak layak
            ['jenis' => 'Nanas', 'r' => 120, 'g' => 100, 'b' => 40, 'panjang' => 15.0, 'diameter' => 9.0, 'area' => 10603, 'kematangan' => 1, 'tekstur' => 'buruk', 'hasil' => false, 'skor' => 22.0, 'akurasi' => 85.0],
            // Durian - layak
            ['jenis' => 'Durian', 'r' => 230, 'g' => 220, 'b' => 100, 'panjang' => 25.0, 'diameter' => 15.0, 'area' => 29452, 'kematangan' => 3, 'tekstur' => 'baik', 'hasil' => true, 'skor' => 92.0, 'akurasi' => 94.0],
            // Durian - tidak layak
            ['jenis' => 'Durian', 'r' => 100, 'g' => 90, 'b' => 50, 'panjang' => 18.0, 'diameter' => 12.0, 'area' => 16964, 'kematangan' => 1, 'tekstur' => 'buruk', 'hasil' => false, 'skor' => 15.0, 'akurasi' => 83.5],
            // Anggur - tidak layak
            ['jenis' => 'Anggur', 'r' => 80, 'g' => 70, 'b' => 60, 'panjang' => 1.5, 'diameter' => 1.2, 'area' => 113, 'kematangan' => 1, 'tekstur' => 'buruk', 'hasil' => false, 'skor' => 12.0, 'akurasi' => 82.0],
            // Strawberry - tidak layak
            ['jenis' => 'Strawberry', 'r' => 150, 'g' => 100, 'b' => 80, 'panjang' => 2.5, 'diameter' => 2.0, 'area' => 314, 'kematangan' => 1, 'tekstur' => 'buruk', 'hasil' => false, 'skor' => 19.0, 'akurasi' => 84.8],
            // Mangga - tidak layak
            ['jenis' => 'Mangga', 'r' => 60, 'g' => 80, 'b' => 30, 'panjang' => 8.0, 'diameter' => 5.0, 'area' => 3140, 'kematangan' => 1, 'tekstur' => 'buruk', 'hasil' => false, 'skor' => 18.0, 'akurasi' => 86.0],
            // Pisang - setengah matang layak
            ['jenis' => 'Pisang', 'r' => 200, 'g' => 200, 'b' => 80, 'panjang' => 16.0, 'diameter' => 3.2, 'area' => 4020, 'kematangan' => 2, 'tekstur' => 'baik', 'hasil' => true, 'skor' => 70.0, 'akurasi' => 88.0],
            // Jeruk - setengah matang
            ['jenis' => 'Jeruk', 'r' => 200, 'g' => 180, 'b' => 50, 'panjang' => 6.5, 'diameter' => 6.8, 'area' => 3631, 'kematangan' => 2, 'tekstur' => 'baik', 'hasil' => true, 'skor' => 74.0, 'akurasi' => 89.5],
            // Apel - setengah matang
            ['jenis' => 'Apel', 'r' => 180, 'g' => 120, 'b' => 60, 'panjang' => 6.5, 'diameter' => 7.0, 'area' => 3848, 'kematangan' => 2, 'tekstur' => 'baik', 'hasil' => true, 'skor' => 71.0, 'akurasi' => 87.8],
            // Semangka - setengah matang
            ['jenis' => 'Semangka', 'r' => 200, 'g' => 80, 'b' => 100, 'panjang' => 25.0, 'diameter' => 22.0, 'area' => 38013, 'kematangan' => 2, 'tekstur' => 'baik', 'hasil' => true, 'skor' => 69.0, 'akurasi' => 87.0],
        ];

        foreach ($dataPemeriksaan as $index => $data) {
            $jenisBuah = $jenisBuahs->where('nama', $data['jenis'])->first();

            Pemeriksaan::create([
                'user_id' => $user->id,
                'jenis_buah_id' => $jenisBuah->id,
                'gambar' => null,
                'warna_r' => $data['r'],
                'warna_g' => $data['g'],
                'warna_b' => $data['b'],
                'panjang' => $data['panjang'],
                'diameter' => $data['diameter'],
                'area' => $data['area'],
                'tingkat_kematangan' => $data['kematangan'],
                'tekstur' => $data['tekstur'],
                'hasil_deteksi' => $data['hasil'],
                'skor_kualitas' => $data['skor'],
                'akurasi_model' => $data['akurasi'],
                'catatan' => null,
                'created_at' => now()->subDays(25 - $index)->subHours(rand(1, 12)),
                'updated_at' => now()->subDays(25 - $index)->subHours(rand(1, 12)),
            ]);
        }
    }
}
