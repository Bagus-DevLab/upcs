<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">Deteksi Kualitas Buah</h2>
    </x-slot>

    <div class="max-w-4xl">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Form Deteksi Kualitas</h3>
                <p class="text-sm text-gray-500 mt-0.5">Masukkan data buah untuk mendeteksi kualitas secara otomatis menggunakan model AI</p>
            </div>

            <form action="{{ route('deteksi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Section 1: Informasi Dasar --}}
                <div class="border border-gray-200 rounded-lg p-5">
                    <h4 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-xs font-bold">1</span>
                        Informasi Dasar
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Jenis Buah --}}
                        <div>
                            <label for="jenis_buah_id" class="block text-sm font-medium text-gray-700 mb-1">Jenis Buah <span class="text-red-500">*</span></label>
                            <select name="jenis_buah_id" id="jenis_buah_id"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm" required>
                                <option value="">-- Pilih Jenis Buah --</option>
                                @foreach($jenisBuahs as $buah)
                                    <option value="{{ $buah->id }}" {{ old('jenis_buah_id') == $buah->id ? 'selected' : '' }}>{{ $buah->nama }}</option>
                                @endforeach
                            </select>
                            @error('jenis_buah_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Upload Gambar --}}
                        <div>
                            <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">Gambar Buah</label>
                            <div x-data="{ preview: null }">
                                <input type="file" name="gambar" id="gambar" accept="image/*"
                                       class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100"
                                       @change="preview = URL.createObjectURL($event.target.files[0])">
                                <template x-if="preview">
                                    <img :src="preview" class="mt-2 w-32 h-32 object-cover rounded-lg border border-gray-200">
                                </template>
                            </div>
                            @error('gambar')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 2: Warna Buah (RGB) --}}
                <div class="border border-gray-200 rounded-lg p-5">
                    <h4 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-xs font-bold">2</span>
                        Warna Buah (Nilai RGB)
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4" x-data="{
                        r: {{ old('warna_r', 128) }},
                        g: {{ old('warna_g', 128) }},
                        b: {{ old('warna_b', 128) }}
                    }">
                        {{-- Red --}}
                        <div>
                            <label for="warna_r" class="block text-sm font-medium text-gray-700 mb-1">Red (R) <span class="text-red-500">*</span></label>
                            <div class="flex items-center gap-2">
                                <input type="range" min="0" max="255" x-model="r" class="flex-1 h-2 bg-red-200 rounded-lg appearance-none cursor-pointer accent-red-500">
                                <input type="number" name="warna_r" id="warna_r" x-model="r" min="0" max="255"
                                       class="w-20 rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm text-center" required>
                            </div>
                            @error('warna_r')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Green --}}
                        <div>
                            <label for="warna_g" class="block text-sm font-medium text-gray-700 mb-1">Green (G) <span class="text-red-500">*</span></label>
                            <div class="flex items-center gap-2">
                                <input type="range" min="0" max="255" x-model="g" class="flex-1 h-2 bg-green-200 rounded-lg appearance-none cursor-pointer accent-green-500">
                                <input type="number" name="warna_g" id="warna_g" x-model="g" min="0" max="255"
                                       class="w-20 rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm text-center" required>
                            </div>
                            @error('warna_g')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Blue --}}
                        <div>
                            <label for="warna_b" class="block text-sm font-medium text-gray-700 mb-1">Blue (B) <span class="text-red-500">*</span></label>
                            <div class="flex items-center gap-2">
                                <input type="range" min="0" max="255" x-model="b" class="flex-1 h-2 bg-blue-200 rounded-lg appearance-none cursor-pointer accent-blue-500">
                                <input type="number" name="warna_b" id="warna_b" x-model="b" min="0" max="255"
                                       class="w-20 rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm text-center" required>
                            </div>
                            @error('warna_b')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Color Preview --}}
                        <div class="md:col-span-3">
                            <p class="text-xs text-gray-500 mb-1">Preview Warna:</p>
                            <div class="flex items-center gap-3">
                                <div class="w-16 h-16 rounded-lg border-2 border-gray-200 shadow-inner"
                                     :style="`background-color: rgb(${r}, ${g}, ${b})`"></div>
                                <span class="text-sm text-gray-600" x-text="`RGB(${r}, ${g}, ${b})`"></span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section 3: Ukuran Buah --}}
                <div class="border border-gray-200 rounded-lg p-5">
                    <h4 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-xs font-bold">3</span>
                        Ukuran Buah
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        {{-- Panjang --}}
                        <div>
                            <label for="panjang" class="block text-sm font-medium text-gray-700 mb-1">Panjang (cm) <span class="text-red-500">*</span></label>
                            <input type="number" name="panjang" id="panjang" value="{{ old('panjang') }}" step="0.1" min="0.1"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm"
                                   placeholder="Contoh: 7.5" required>
                            @error('panjang')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Diameter --}}
                        <div>
                            <label for="diameter" class="block text-sm font-medium text-gray-700 mb-1">Diameter (cm) <span class="text-red-500">*</span></label>
                            <input type="number" name="diameter" id="diameter" value="{{ old('diameter') }}" step="0.1" min="0.1"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm"
                                   placeholder="Contoh: 8.0" required>
                            @error('diameter')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Area --}}
                        <div>
                            <label for="area" class="block text-sm font-medium text-gray-700 mb-1">Area (pixel) <span class="text-red-500">*</span></label>
                            <input type="number" name="area" id="area" value="{{ old('area') }}" step="1" min="1"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm"
                                   placeholder="Contoh: 5024" required>
                            @error('area')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 4: Kondisi Buah --}}
                <div class="border border-gray-200 rounded-lg p-5">
                    <h4 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-xs font-bold">4</span>
                        Kondisi Buah
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Tingkat Kematangan --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tingkat Kematangan <span class="text-red-500">*</span></label>
                            <div class="space-y-2">
                                <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-yellow-50 cursor-pointer transition-colors">
                                    <input type="radio" name="tingkat_kematangan" value="1" {{ old('tingkat_kematangan') == '1' ? 'checked' : '' }}
                                           class="text-yellow-500 focus:ring-yellow-500" required>
                                    <div>
                                        <span class="text-sm font-medium text-gray-800">Mentah</span>
                                        <span class="inline-flex ml-2 items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Skor 1</span>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-orange-50 cursor-pointer transition-colors">
                                    <input type="radio" name="tingkat_kematangan" value="2" {{ old('tingkat_kematangan') == '2' ? 'checked' : '' }}
                                           class="text-orange-500 focus:ring-orange-500">
                                    <div>
                                        <span class="text-sm font-medium text-gray-800">Setengah Matang</span>
                                        <span class="inline-flex ml-2 items-center px-2 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-700">Skor 2</span>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-emerald-50 cursor-pointer transition-colors">
                                    <input type="radio" name="tingkat_kematangan" value="3" {{ old('tingkat_kematangan') == '3' ? 'checked' : '' }}
                                           class="text-emerald-500 focus:ring-emerald-500">
                                    <div>
                                        <span class="text-sm font-medium text-gray-800">Matang</span>
                                        <span class="inline-flex ml-2 items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Skor 3</span>
                                    </div>
                                </label>
                            </div>
                            @error('tingkat_kematangan')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tekstur --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tekstur Buah <span class="text-red-500">*</span></label>
                            <div class="space-y-2">
                                <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-emerald-50 cursor-pointer transition-colors">
                                    <input type="radio" name="tekstur" value="baik" {{ old('tekstur') == 'baik' ? 'checked' : '' }}
                                           class="text-emerald-500 focus:ring-emerald-500" required>
                                    <div>
                                        <span class="text-sm font-medium text-gray-800">Baik</span>
                                        <p class="text-xs text-gray-500">Permukaan mulus, tidak ada cacat</p>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-red-50 cursor-pointer transition-colors">
                                    <input type="radio" name="tekstur" value="buruk" {{ old('tekstur') == 'buruk' ? 'checked' : '' }}
                                           class="text-red-500 focus:ring-red-500">
                                    <div>
                                        <span class="text-sm font-medium text-gray-800">Buruk</span>
                                        <p class="text-xs text-gray-500">Ada memar, bercak, atau kerusakan</p>
                                    </div>
                                </label>
                            </div>
                            @error('tekstur')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 5: Catatan --}}
                <div class="border border-gray-200 rounded-lg p-5">
                    <h4 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-xs font-bold">5</span>
                        Catatan Tambahan
                    </h4>
                    <textarea name="catatan" id="catatan" rows="3"
                              class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm"
                              placeholder="Catatan tambahan (opsional)...">{{ old('catatan') }}</textarea>
                </div>

                {{-- Submit --}}
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-emerald-600 text-white px-6 py-3 rounded-lg text-sm font-semibold hover:bg-emerald-700 transition-colors shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Deteksi Kualitas Buah
                    </button>
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-5 py-3 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
