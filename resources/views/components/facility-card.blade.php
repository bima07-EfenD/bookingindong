@props(['facility'])

<div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
    <!-- Image -->
    @if($facility->gambar)
        <img src="{{ asset('storage/' . $facility->gambar) }}" alt="{{ $facility->nama }}" class="w-full h-48 object-cover">
    @else
        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
            <span class="text-gray-400">Tidak ada gambar</span>
        </div>
    @endif

    <!-- Content -->
    <div class="p-4">
        <!-- Category Badge -->
        <div class="mb-2">
            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">
                {{ $facility->category->nama ?? 'N/A' }}
            </span>
        </div>

        <!-- Title -->
        <h3 class="font-bold text-lg text-gray-900 mb-1">{{ $facility->nama }}</h3>

        <!-- Description -->
        <p class="text-gray-600 text-sm mb-3">{{ Str::limit($facility->deskripsi, 60) }}</p>

        <!-- Info -->
        <div class="grid grid-cols-2 gap-2 mb-4 text-sm">
            <div>
                <span class="text-gray-600">👥</span>
                <p class="font-semibold">{{ $facility->kapasitas }} org</p>
            </div>
            <div>
                <span class="text-gray-600">📍</span>
                <p class="font-semibold text-xs">{{ Str::limit($facility->alamat, 20) }}</p>
            </div>
        </div>

        <!-- Price & Button -->
        <div class="flex justify-between items-center">
            <div>
                <p class="text-xs text-gray-600">Harga/hari</p>
                <p class="text-lg font-bold text-green-600">
                    Rp {{ number_format($facility->harga_per_hari, 0, ',', '.') }}
                </p>
            </div>
            <a href="{{ route('customer.facilities.show', $facility->id) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-3 rounded text-sm">
                Detail
            </a>
        </div>
    </div>
</div>
