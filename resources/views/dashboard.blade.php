<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">Dashboard</h2>
    </x-slot>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Total Jenis Buah --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Jenis Buah</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalJenisBuah }}</p>
                    <p class="text-xs text-gray-400 mt-1">Kategori terdaftar</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Pemeriksaan --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Pemeriksaan</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalPemeriksaan }}</p>
                    <p class="text-xs text-gray-400 mt-1">Sesi pemeriksaan</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Buah Layak --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Buah Layak</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $totalLayak }}</p>
                    <p class="text-xs text-emerald-500 mt-1">{{ $persenLayak }}% dari total</p>
                </div>
                <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Buah Tidak Layak --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Buah Tidak Layak</p>
                    <p class="text-2xl font-bold text-red-600 mt-1">{{ $totalTidakLayak }}</p>
                    <p class="text-xs text-red-500 mt-1">{{ $persenTidakLayak }}% dari total</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 2: Distribusi & Akurasi --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
        {{-- Distribusi Kematangan --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Distribusi Tingkat Kematangan</h3>
            <div class="space-y-3">
                @php
                    $totalKematangan = array_sum($distribusiKematangan);
                @endphp
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Mentah (Skor 1)</span>
                        <span class="font-medium">{{ $distribusiKematangan['mentah'] }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                        <div class="bg-yellow-400 h-2.5 rounded-full" style="width: {{ $totalKematangan > 0 ? ($distribusiKematangan['mentah'] / $totalKematangan) * 100 : 0 }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Setengah Matang (Skor 2)</span>
                        <span class="font-medium">{{ $distribusiKematangan['setengah_matang'] }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                        <div class="bg-orange-400 h-2.5 rounded-full" style="width: {{ $totalKematangan > 0 ? ($distribusiKematangan['setengah_matang'] / $totalKematangan) * 100 : 0 }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Matang (Skor 3)</span>
                        <span class="font-medium">{{ $distribusiKematangan['matang'] }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                        <div class="bg-emerald-500 h-2.5 rounded-full" style="width: {{ $totalKematangan > 0 ? ($distribusiKematangan['matang'] / $totalKematangan) * 100 : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Distribusi Kualitas --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Distribusi Kualitas</h3>
            <div class="flex items-center justify-center gap-8 h-32">
                <div class="text-center">
                    <div class="w-20 h-20 rounded-full bg-emerald-100 flex items-center justify-center mx-auto mb-2">
                        <span class="text-xl font-bold text-emerald-600">{{ $persenLayak }}%</span>
                    </div>
                    <p class="text-xs text-gray-500">Layak</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-2">
                        <span class="text-xl font-bold text-red-600">{{ $persenTidakLayak }}%</span>
                    </div>
                    <p class="text-xs text-gray-500">Tidak Layak</p>
                </div>
            </div>
        </div>

        {{-- Rata-rata Akurasi Model --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Performa Model AI</h3>
            <div class="flex flex-col items-center justify-center h-32">
                <div class="relative w-24 h-24">
                    <svg class="w-24 h-24 transform -rotate-90" viewBox="0 0 36 36">
                        <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                              fill="none" stroke="#e5e7eb" stroke-width="3"/>
                        <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                              fill="none" stroke="#10b981" stroke-width="3"
                              stroke-dasharray="{{ $rataAkurasi }}, 100"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-lg font-bold text-gray-800">{{ $rataAkurasi }}%</span>
                    </div>
                </div>
                <p class="text-xs text-gray-500 mt-2">Rata-rata Akurasi</p>
            </div>
        </div>
    </div>

    {{-- Row 3: Quick Action & Pemeriksaan Terakhir --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-6">
        {{-- Quick Action --}}
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-xl shadow-sm p-5 text-white">
            <h3 class="text-sm font-semibold mb-2">Mulai Deteksi Baru</h3>
            <p class="text-xs text-emerald-100 mb-4">Upload gambar buah dan masukkan data untuk mendeteksi kualitas buah secara otomatis.</p>
            <a href="{{ route('deteksi.create') }}"
               class="inline-flex items-center gap-2 bg-white text-emerald-700 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-emerald-50 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Deteksi Sekarang
            </a>
        </div>

        {{-- Pemeriksaan Terakhir --}}
        <div class="lg:col-span-3 bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-gray-700">5 Pemeriksaan Terakhir</h3>
                <a href="{{ route('riwayat.index') }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-medium">Lihat Semua &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b border-gray-100">
                            <th class="pb-2 font-medium">Tanggal</th>
                            <th class="pb-2 font-medium">Jenis Buah</th>
                            <th class="pb-2 font-medium">Kematangan</th>
                            <th class="pb-2 font-medium">Skor</th>
                            <th class="pb-2 font-medium">Hasil</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($pemeriksaanTerakhir as $p)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2.5 text-gray-600">{{ $p->created_at->format('d/m/Y') }}</td>
                            <td class="py-2.5 font-medium text-gray-800">{{ $p->jenisBuah->nama }}</td>
                            <td class="py-2.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                    {{ $p->tingkat_kematangan == 3 ? 'bg-emerald-100 text-emerald-700' : ($p->tingkat_kematangan == 2 ? 'bg-orange-100 text-orange-700' : 'bg-yellow-100 text-yellow-700') }}">
                                    {{ $p->label_kematangan }}
                                </span>
                            </td>
                            <td class="py-2.5 text-gray-600">{{ $p->skor_kualitas }}</td>
                            <td class="py-2.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $p->hasil_deteksi ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $p->label_hasil }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400">Belum ada data pemeriksaan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Row 4: Statistik Per Jenis Buah --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Statistik Per Jenis Buah</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
            @foreach($statistikPerBuah as $buah)
            <div class="bg-gray-50 rounded-lg p-3 text-center">
                <p class="text-sm font-semibold text-gray-800">{{ $buah->nama }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $buah->pemeriksaans_count }} pemeriksaan</p>
                <div class="flex justify-center gap-2 mt-2">
                    <span class="text-xs text-emerald-600 font-medium">{{ $buah->layak_count }} layak</span>
                    <span class="text-xs text-red-500 font-medium">{{ $buah->tidak_layak_count }} tidak</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
