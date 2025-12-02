<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Daftar Fasilitas Publik</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            <main>
<div class="flex">
    <!-- Sidebar -->
    @include('layouts.pelanggan-sidebar')

    <!-- Main Content -->
    <div class="flex-1 p-8 bg-gray-100">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Fasilitas Publik Tersedia</h1>
            <p class="text-gray-600 mt-2">Temukan dan pesan fasilitas publik sesuai kebutuhan Anda</p>
        </div>

        <!-- Filters & Search -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <form action="{{ route('customer.facilities.index') }}" method="GET" class="grid grid-cols-4 gap-4">
                <!-- Search -->
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Cari Fasilitas</label>
                    <input type="text" name="search" placeholder="Nama fasilitas, alamat..." value="{{ request('search') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Category Filter -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                    <select name="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Price Filter -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Harga Max (Rp)</label>
                    <input type="number" name="max_price" placeholder="Contoh: 1000000" value="{{ request('max_price') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Button -->
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Cari Fasilitas
                    </button>
                </div>
            </form>
        </div>

        <!-- Results -->
        @if($facilities->count())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @foreach($facilities as $facility)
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
                                    <span class="text-gray-600">👥 Kapasitas:</span>
                                    <p class="font-semibold">{{ $facility->kapasitas }} orang</p>
                                </div>
                                <div>
                                    <span class="text-gray-600">📍 Lokasi:</span>
                                    <p class="font-semibold">{{ Str::limit($facility->alamat, 25) }}</p>
                                </div>
                            </div>

                            <!-- Price & Button -->
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-xs text-gray-600">Harga per hari</p>
                                    <p class="text-lg font-bold text-green-600">
                                        Rp {{ number_format($facility->harga_per_hari, 0, ',', '.') }}
                                    </p>
                                </div>
                                <a href="{{ route('customer.facilities.show', $facility->id) }}"
                                   class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $facilities->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <p class="text-gray-500 text-xl mb-4">Tidak ada fasilitas yang sesuai dengan kriteria pencarian</p>
                <a href="{{ route('customer.facilities.index') }}" class="text-blue-600 hover:text-blue-900 font-medium">
                    Lihat semua fasilitas →
                </a>
            </div>
        @endif
    </div>
</div>
            </main>
        </div>
    </body>
</html>
