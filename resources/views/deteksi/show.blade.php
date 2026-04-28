<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">Hasil Deteksi Kualitas</h2>
    </x-slot>

    <div class="max-w-4xl">
        {{-- Hasil Utama --}}
        <div class="mb-6 rounded-xl shadow-sm border overflow-hidden {{ $deteksi->hasil_deteksi ? 'bg-gradient-to-r from-emerald-500 to-emerald-600 border-emerald-400' : 'bg-gradient-to-r from-red-500 to-red-600 border-red-400' }}">
            <div class="p-6 text-white text-center">
                <div class="flex items-center justify-center gap-3 mb-2">
                    @if($deteksi->hasil_deteksi)
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    @else
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    @endif
                    <h2 class="text-3xl font-bold">{{ $deteksi->hasil_deteksi ? 'LAYAK' : 'TIDAK LAYAK' }}</h2>
                </div>
                <p class="text-white/80 text-sm">Buah {{ $deteksi->jenisBuah->nama }} dinyatakan <strong>{{ $deteksi->hasil_deteksi ? 'layak konsumsi' : 'tidak layak konsumsi' }}</strong></p>
                <div class="flex items-center justify-center gap-6 mt-4">
                    <div class="text-center">
                        <p class="text-2xl font-bold">{{ $deteksi->skor_kualitas }}</p>
                        <p class="text-xs text-white/70">Skor Kualitas</p>
                    </div>
                    <div class="w-px h-10 bg-white/30"></div>
                    <div class="text-center">
                        <p class="text-2xl font-bold">{{ $deteksi->akurasi_model }}%</p>
                        <p class="text-xs text-white/70">Akurasi Model</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
            {{-- Detail Buah --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">Detail Buah</h3>
                <dl class="space-y-3">
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Jenis Buah</dt>
                        <dd class="text-sm font-medium text-gray-800">{{ $deteksi->jenisBuah->nama }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Tingkat Kematangan</dt>
                        <dd>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $deteksi->tingkat_kematangan == 3 ? 'bg-emerald-100 text-emerald-700' : ($deteksi->tingkat_kematangan == 2 ? 'bg-orange-100 text-orange-700' : 'bg-yellow-100 text-yellow-700') }}">
                                {{ $deteksi->label_kematangan }} (Skor {{ $deteksi->tingkat_kematangan }})
                            </span>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Tekstur</dt>
                        <dd>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $deteksi->tekstur === 'baik' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                {{ ucfirst($deteksi->tekstur) }}
                            </span>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Diperiksa oleh</dt>
                        <dd class="text-sm font-medium text-gray-800">{{ $deteksi->user->name }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Tanggal</dt>
                        <dd class="text-sm font-medium text-gray-800">{{ $deteksi->created_at->format('d M Y, H:i') }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Warna & Ukuran --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">Warna & Ukuran</h3>

                {{-- Warna --}}
                <div class="mb-4">
                    <p class="text-xs text-gray-500 mb-2">Warna Buah (RGB)</p>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-lg border-2 border-gray-200 shadow-inner"
                             style="background-color: {{ $deteksi->warna_rgb }}"></div>
                        <div class="text-sm">
                            <p class="font-medium text-gray-800">{{ $deteksi->warna_rgb }}</p>
                            <p class="text-gray-500">R: {{ $deteksi->warna_r }} | G: {{ $deteksi->warna_g }} | B: {{ $deteksi->warna_b }}</p>
                        </div>
                    </div>
                </div>

                {{-- Ukuran --}}
                <div>
                    <p class="text-xs text-gray-500 mb-2">Ukuran Buah</p>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-gray-50 rounded-lg p-3 text-center">
                            <p class="text-lg font-bold text-gray-800">{{ $deteksi->panjang }}</p>
                            <p class="text-xs text-gray-500">Panjang (cm)</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 text-center">
                            <p class="text-lg font-bold text-gray-800">{{ $deteksi->diameter }}</p>
                            <p class="text-xs text-gray-500">Diameter (cm)</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 text-center">
                            <p class="text-lg font-bold text-gray-800">{{ number_format($deteksi->area) }}</p>
                            <p class="text-xs text-gray-500">Area (px)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Gambar Buah --}}
        @if($deteksi->gambar)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Gambar Buah</h3>
            <img src="{{ Storage::url($deteksi->gambar) }}" alt="Gambar {{ $deteksi->jenisBuah->nama }}"
                 class="max-w-md rounded-lg border border-gray-200 shadow-sm">
        </div>
        @endif

        {{-- Akurasi Model --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Performa Model AI</h3>
            <div class="flex items-center gap-4">
                <div class="flex-1">
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Akurasi Model</span>
                        <span class="font-bold text-gray-800">{{ $deteksi->akurasi_model }}%</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-3">
                        <div class="h-3 rounded-full transition-all duration-500 {{ $deteksi->akurasi_model >= 90 ? 'bg-emerald-500' : ($deteksi->akurasi_model >= 80 ? 'bg-yellow-500' : 'bg-red-500') }}"
                             style="width: {{ $deteksi->akurasi_model }}%"></div>
                    </div>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-4">
                <div class="flex-1">
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Skor Kualitas</span>
                        <span class="font-bold text-gray-800">{{ $deteksi->skor_kualitas }}/100</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-3">
                        <div class="h-3 rounded-full transition-all duration-500 {{ $deteksi->skor_kualitas >= 60 ? 'bg-emerald-500' : 'bg-red-500' }}"
                             style="width: {{ $deteksi->skor_kualitas }}%"></div>
                    </div>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-3">* Threshold kualitas: Skor >= 60 = Layak | Skor < 60 = Tidak Layak</p>
        </div>

        {{-- Catatan --}}
        @if($deteksi->catatan)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Catatan</h3>
            <p class="text-sm text-gray-600">{{ $deteksi->catatan }}</p>
        </div>
        @endif

        {{-- Action Buttons --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('deteksi.create') }}"
               class="inline-flex items-center gap-2 bg-emerald-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold hover:bg-emerald-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Deteksi Lagi
            </a>
            <a href="{{ route('riwayat.index') }}"
               class="inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-5 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Lihat Riwayat
            </a>
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-5 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                Dashboard
            </a>
        </div>
    </div>
</x-app-layout>
