<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">Model AI/ML</h2>
    </x-slot>

    {{-- Model Info Card --}}
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl shadow-sm p-6 text-white mb-6">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold">FruitQuality AI Model</h3>
                        <p class="text-sm text-white/70">Rule-Based Classification System v1.0</p>
                    </div>
                </div>
                <p class="text-sm text-white/80 mt-2 max-w-xl">
                    Model deteksi kualitas buah menggunakan pendekatan rule-based classification dengan pembobotan multi-variabel.
                    Sistem mengevaluasi tingkat kematangan, tekstur, warna RGB, dan ukuran buah untuk menentukan kelayakan konsumsi.
                </p>
            </div>
            <div class="mt-4 md:mt-0 flex items-center gap-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white/20 text-white">
                    Aktif
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white/20 text-white">
                    v1.0.0
                </span>
            </div>
        </div>
    </div>

    {{-- Statistik Performa --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Prediksi</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalPrediksi }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Rata-rata Akurasi</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $rataAkurasi }}%</p>
                </div>
                <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Akurasi Tertinggi</p>
                    <p class="text-2xl font-bold text-blue-600 mt-1">{{ $akurasiTertinggi }}%</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Akurasi Terendah</p>
                    <p class="text-2xl font-bold text-amber-600 mt-1">{{ $akurasiTerendah }}%</p>
                </div>
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
        {{-- Distribusi Akurasi --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Distribusi Akurasi Model</h3>
            <div class="space-y-3">
                @foreach($distribusiAkurasi as $range => $count)
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">{{ $range }}</span>
                        <span class="font-medium text-gray-800">{{ $count }} prediksi</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                        <div class="bg-indigo-500 h-2.5 rounded-full" style="width: {{ $totalPrediksi > 0 ? ($count / $totalPrediksi) * 100 : 0 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Hasil Prediksi --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Distribusi Hasil Prediksi</h3>
            <div class="flex items-center justify-center gap-8 mb-4">
                <div class="text-center">
                    <div class="w-20 h-20 rounded-full bg-emerald-100 flex items-center justify-center mx-auto mb-2">
                        <span class="text-xl font-bold text-emerald-600">{{ $totalLayak }}</span>
                    </div>
                    <p class="text-xs text-gray-500">Layak</p>
                    <p class="text-xs font-medium text-emerald-600">{{ $totalPrediksi > 0 ? round(($totalLayak / $totalPrediksi) * 100, 1) : 0 }}%</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-2">
                        <span class="text-xl font-bold text-red-600">{{ $totalTidakLayak }}</span>
                    </div>
                    <p class="text-xs text-gray-500">Tidak Layak</p>
                    <p class="text-xs font-medium text-red-600">{{ $totalPrediksi > 0 ? round(($totalTidakLayak / $totalPrediksi) * 100, 1) : 0 }}%</p>
                </div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3 text-center">
                <p class="text-sm text-gray-600">Rata-rata Skor Kualitas: <span class="font-bold text-gray-800">{{ $rataSkor }}/100</span></p>
            </div>
        </div>
    </div>

    {{-- Detail Algoritma --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Detail Algoritma Rule-Based</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="border border-gray-200 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-gray-800 mb-2">Variabel Input (Fitur)</h4>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mt-1.5 shrink-0"></span>
                        <span><strong>Tingkat Kematangan</strong> - Skor 1-3 (Mentah, Setengah Matang, Matang)</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mt-1.5 shrink-0"></span>
                        <span><strong>Tekstur Buah</strong> - Kategori Baik/Buruk</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mt-1.5 shrink-0"></span>
                        <span><strong>Warna RGB</strong> - Nilai Red, Green, Blue (0-255)</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mt-1.5 shrink-0"></span>
                        <span><strong>Ukuran</strong> - Panjang (cm), Diameter (cm), Area (pixel)</span>
                    </li>
                </ul>
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-gray-800 mb-2">Pembobotan Skor</h4>
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Tingkat Kematangan</span>
                        <span class="font-bold text-indigo-600">30%</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-indigo-500 h-2 rounded-full" style="width: 30%"></div>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Tekstur Buah</span>
                        <span class="font-bold text-indigo-600">25%</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-indigo-500 h-2 rounded-full" style="width: 25%"></div>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Warna (Kecerahan RGB)</span>
                        <span class="font-bold text-indigo-600">25%</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-indigo-500 h-2 rounded-full" style="width: 25%"></div>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Ukuran (Proporsionalitas)</span>
                        <span class="font-bold text-indigo-600">20%</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-indigo-500 h-2 rounded-full" style="width: 20%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 bg-amber-50 border border-amber-200 rounded-lg p-4">
            <div class="flex items-start gap-2">
                <svg class="w-5 h-5 text-amber-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="text-sm text-amber-800">
                    <p class="font-semibold">Threshold Keputusan</p>
                    <p class="mt-1">Buah dinyatakan <strong>LAYAK</strong> jika skor kualitas total &ge; 60 dari 100. Skor di bawah 60 dinyatakan <strong>TIDAK LAYAK</strong> konsumsi.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Variabel --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Tabel Variabel & Satuan</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 bg-gray-50">
                        <th class="px-4 py-3 font-medium">No</th>
                        <th class="px-4 py-3 font-medium">Variabel</th>
                        <th class="px-4 py-3 font-medium">Satuan / Skala</th>
                        <th class="px-4 py-3 font-medium">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr class="hover:bg-gray-50"><td class="px-4 py-3">1</td><td class="px-4 py-3 font-medium">Data Jenis Buah</td><td class="px-4 py-3">Kategori / Jumlah</td><td class="px-4 py-3 text-gray-500">Jenis buah yang terdaftar dalam sistem</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-4 py-3">2</td><td class="px-4 py-3 font-medium">Tingkat Kematangan</td><td class="px-4 py-3">Skor 1-3</td><td class="px-4 py-3 text-gray-500">1 = Mentah, 2 = Setengah Matang, 3 = Matang</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-4 py-3">3</td><td class="px-4 py-3 font-medium">Gambar Digital Buah</td><td class="px-4 py-3">File / Jumlah</td><td class="px-4 py-3 text-gray-500">File gambar (JPEG/PNG) yang diupload</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-4 py-3">4</td><td class="px-4 py-3 font-medium">Warna Buah</td><td class="px-4 py-3">Nilai RGB (0-255)</td><td class="px-4 py-3 text-gray-500">Komponen Red, Green, Blue</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-4 py-3">5</td><td class="px-4 py-3 font-medium">Ukuran Buah</td><td class="px-4 py-3">cm / pixel</td><td class="px-4 py-3 text-gray-500">Panjang, Diameter (cm), Area (pixel)</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-4 py-3">6</td><td class="px-4 py-3 font-medium">Hasil Deteksi</td><td class="px-4 py-3">Kategori (0/1)</td><td class="px-4 py-3 text-gray-500">0 = Tidak Layak, 1 = Layak</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-4 py-3">7</td><td class="px-4 py-3 font-medium">Riwayat Pemeriksaan</td><td class="px-4 py-3">Jumlah sesi / log</td><td class="px-4 py-3 text-gray-500">Catatan setiap sesi pemeriksaan</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-4 py-3">8</td><td class="px-4 py-3 font-medium">Model AI/ML</td><td class="px-4 py-3">Akurasi (%)</td><td class="px-4 py-3 text-gray-500">Persentase akurasi model prediksi</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-4 py-3">9</td><td class="px-4 py-3 font-medium">Tekstur Buah</td><td class="px-4 py-3">Kategori</td><td class="px-4 py-3 text-gray-500">Baik / Buruk</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
