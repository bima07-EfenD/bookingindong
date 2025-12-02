<x-guest-layout>
    <div class="min-h-screen pl-64 bg-gray-100">
        <div class="flex">
            <!-- Sidebar -->
            @include('layouts.admin-sidebar')

            <!-- Main Content -->
            <div class="flex-1">
                <div class="p-8">
                    <!-- Header -->
                    <div class="mb-8">
                        <a href="{{ route('admin.facility.index') }}" class="text-blue-600 hover:text-blue-900">← Kembali</a>
                        <h1 class="text-3xl font-bold text-gray-900 mt-2">Edit Fasilitas: {{ $facility->nama }}</h1>
                    </div>

                    <!-- Form Card -->
                    <div class="bg-white rounded-lg shadow p-8 max-w-2xl">
                        <form action="{{ route('admin.facility.update', $facility->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Nama Fasilitas -->
                            <div class="mb-6">
                                <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama Fasilitas *</label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama', $facility->nama) }}" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('nama') border-red-500 @enderror">
                                @error('nama')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Kategori -->
                            <div class="mb-6">
                                <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">Kategori Fasilitas *</label>
                                <select id="category_id" name="category_id" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('category_id') border-red-500 @enderror">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $facility->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-6">
                                <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi *</label>
                                <textarea id="deskripsi" name="deskripsi" rows="4" required
                                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi', $facility->deskripsi) }}</textarea>
                                @error('deskripsi')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Alamat -->
                            <div class="mb-6">
                                <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-2">Alamat *</label>
                                <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $facility->alamat) }}" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('alamat') border-red-500 @enderror">
                                @error('alamat')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Kapasitas -->
                            <div class="mb-6">
                                <label for="kapasitas" class="block text-sm font-semibold text-gray-700 mb-2">Kapasitas (orang) *</label>
                                <input type="number" id="kapasitas" name="kapasitas" value="{{ old('kapasitas', $facility->kapasitas) }}" required min="1"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('kapasitas') border-red-500 @enderror">
                                @error('kapasitas')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Harga Per Hari -->
                            <div class="mb-6">
                                <label for="harga_per_hari" class="block text-sm font-semibold text-gray-700 mb-2">Harga Per Hari (Rp) *</label>
                                <input type="number" id="harga_per_hari" name="harga_per_hari" value="{{ old('harga_per_hari', $facility->harga_per_hari) }}" required min="0" step="1000"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('harga_per_hari') border-red-500 @enderror">
                                @error('harga_per_hari')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Lokasi GPS -->
                            <div class="mb-6">
                                <label for="lokasi_gps" class="block text-sm font-semibold text-gray-700 mb-2">Lokasi GPS</label>
                                <input type="text" id="lokasi_gps" name="lokasi_gps" value="{{ old('lokasi_gps', $facility->lokasi_gps) }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('lokasi_gps') border-red-500 @enderror">
                                @error('lokasi_gps')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Gambar -->
                            <div class="mb-6">
                                <label for="gambar" class="block text-sm font-semibold text-gray-700 mb-2">Gambar Fasilitas</label>
                                @if($facility->gambar)
                                    <div class="mb-3">
                                        <p class="text-sm text-gray-600 mb-2">Gambar Saat Ini:</p>
                                        <img src="{{ asset('storage/' . $facility->gambar) }}" alt="{{ $facility->nama }}" class="h-48 w-auto rounded">
                                    </div>
                                @endif
                                <input type="file" id="gambar" name="gambar" accept="image/*"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('gambar') border-red-500 @enderror">
                                <p class="text-gray-500 text-sm mt-1">Kosongkan jika tidak ingin mengubah gambar</p>
                                @error('gambar')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="mb-6">
                                <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                                <div class="flex items-center">
                                    <input type="checkbox" id="status" name="status" value="1" {{ old('status', $facility->status) ? 'checked' : '' }}
                                           class="w-4 h-4 text-blue-600 rounded focus:ring-2 focus:ring-blue-500">
                                    <label for="status" class="ml-2 text-sm text-gray-700">Fasilitas Aktif</label>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="flex gap-4">
                                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Update Fasilitas
                                </button>
                                <a href="{{ route('admin.facility.index') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-center">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
