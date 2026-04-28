<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">Riwayat Pemeriksaan</h2>
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        {{-- Header & Filter --}}
        <div class="p-5 border-b border-gray-100">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Log Pemeriksaan</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Riwayat semua sesi pemeriksaan kualitas buah</p>
                </div>
                <span class="mt-2 sm:mt-0 inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                    Total: {{ $pemeriksaans->total() }} sesi
                </span>
            </div>

            {{-- Filter --}}
            <form action="{{ route('riwayat.index') }}" method="GET" class="flex flex-wrap gap-3">
                <select name="jenis_buah_id" class="rounded-lg border-gray-300 shadow-sm text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Semua Jenis Buah</option>
                    @foreach($jenisBuahs as $buah)
                        <option value="{{ $buah->id }}" {{ request('jenis_buah_id') == $buah->id ? 'selected' : '' }}>{{ $buah->nama }}</option>
                    @endforeach
                </select>

                <select name="hasil" class="rounded-lg border-gray-300 shadow-sm text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Semua Hasil</option>
                    <option value="1" {{ request('hasil') === '1' ? 'selected' : '' }}>Layak</option>
                    <option value="0" {{ request('hasil') === '0' ? 'selected' : '' }}>Tidak Layak</option>
                </select>

                <select name="kematangan" class="rounded-lg border-gray-300 shadow-sm text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Semua Kematangan</option>
                    <option value="1" {{ request('kematangan') == '1' ? 'selected' : '' }}>Mentah</option>
                    <option value="2" {{ request('kematangan') == '2' ? 'selected' : '' }}>Setengah Matang</option>
                    <option value="3" {{ request('kematangan') == '3' ? 'selected' : '' }}>Matang</option>
                </select>

                <button type="submit" class="inline-flex items-center gap-1 bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-emerald-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filter
                </button>

                @if(request()->hasAny(['jenis_buah_id', 'hasil', 'kematangan']))
                    <a href="{{ route('riwayat.index') }}" class="inline-flex items-center gap-1 text-gray-500 hover:text-gray-700 px-3 py-2 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 bg-gray-50">
                        <th class="px-5 py-3 font-medium w-12">No</th>
                        <th class="px-5 py-3 font-medium">Tanggal</th>
                        <th class="px-5 py-3 font-medium">Jenis Buah</th>
                        <th class="px-5 py-3 font-medium">Kematangan</th>
                        <th class="px-5 py-3 font-medium">Warna</th>
                        <th class="px-5 py-3 font-medium">Ukuran</th>
                        <th class="px-5 py-3 font-medium">Tekstur</th>
                        <th class="px-5 py-3 font-medium text-center">Skor</th>
                        <th class="px-5 py-3 font-medium text-center">Akurasi</th>
                        <th class="px-5 py-3 font-medium text-center">Hasil</th>
                        <th class="px-5 py-3 font-medium text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pemeriksaans as $index => $p)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3 text-gray-500">{{ $pemeriksaans->firstItem() + $index }}</td>
                        <td class="px-5 py-3 text-gray-600 whitespace-nowrap">{{ $p->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3 font-medium text-gray-800">{{ $p->jenisBuah->nama }}</td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $p->tingkat_kematangan == 3 ? 'bg-emerald-100 text-emerald-700' : ($p->tingkat_kematangan == 2 ? 'bg-orange-100 text-orange-700' : 'bg-yellow-100 text-yellow-700') }}">
                                {{ $p->label_kematangan }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-5 h-5 rounded border border-gray-200" style="background-color: {{ $p->warna_rgb }}"></div>
                                <span class="text-xs text-gray-500">{{ $p->warna_r }},{{ $p->warna_g }},{{ $p->warna_b }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-xs text-gray-600">
                            {{ $p->panjang }}x{{ $p->diameter }}cm
                        </td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $p->tekstur === 'baik' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                {{ ucfirst($p->tekstur) }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-center font-medium text-gray-800">{{ $p->skor_kualitas }}</td>
                        <td class="px-5 py-3 text-center text-gray-600">{{ $p->akurasi_model }}%</td>
                        <td class="px-5 py-3 text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $p->hasil_deteksi ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                {{ $p->label_hasil }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-center">
                            <a href="{{ route('deteksi.show', $p) }}" class="text-emerald-600 hover:text-emerald-700 text-xs font-medium">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="px-5 py-12 text-center text-gray-400">
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p>Belum ada riwayat pemeriksaan</p>
                            <a href="{{ route('deteksi.create') }}" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium mt-1 inline-block">Mulai deteksi &rarr;</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($pemeriksaans->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">
            {{ $pemeriksaans->withQueryString()->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
