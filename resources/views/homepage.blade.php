@extends('layouts.app')

@section('title', 'Platform Penyewaan Fasilitas Publik')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">Platform Penyewaan Fasilitas Publik</h1>
        <p class="text-xl mb-8 text-blue-100">Temukan dan pesan fasilitas publik terbaik untuk acara Anda</p>

        @auth
            <a href="{{ route('customer.facilities.index') }}" class="inline-block bg-white text-blue-600 font-bold py-3 px-8 rounded-lg hover:bg-gray-100 transition">
                Cari Fasilitas Sekarang
            </a>
        @else
            <div class="flex gap-4 justify-center">
                <a href="{{ route('login') }}" class="inline-block bg-white text-blue-600 font-bold py-3 px-8 rounded-lg hover:bg-gray-100 transition">
                    Login
                </a>
                <a href="{{ route('register') }}" class="inline-block bg-blue-400 text-white font-bold py-3 px-8 rounded-lg hover:bg-blue-500 transition">
                    Daftar Akun Baru
                </a>
            </div>
        @endauth
    </div>
</div>

<!-- Featured Facilities Section -->
<div class="container mx-auto px-4 py-16">
    <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">Fasilitas Unggulan</h2>
        <p class="text-gray-600 text-lg">Pilihan terbaik dari fasilitas publik kami</p>
    </div>

    @if($facilities->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            @foreach($facilities as $facility)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition transform hover:scale-105">
                    <!-- Image -->
                    @if($facility->gambar)
                        <img src="{{ asset('storage/' . $facility->gambar) }}" alt="{{ $facility->nama }}" class="w-full h-64 object-cover">
                    @else
                        <div class="w-full h-64 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                            <span class="text-gray-500 text-lg">Fasilitas</span>
                        </div>
                    @endif

                    <!-- Content -->
                    <div class="p-6">
                        <!-- Category Badge -->
                        <div class="mb-3">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-bold">
                                {{ $facility->category->nama ?? 'N/A' }}
                            </span>
                        </div>

                        <!-- Title -->
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $facility->nama }}</h3>

                        <!-- Description -->
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($facility->deskripsi, 100) }}</p>

                        <!-- Info Grid -->
                        <div class="grid grid-cols-2 gap-3 mb-6 text-sm">
                            <div class="flex items-center gap-2">
                                <span class="text-2xl">👥</span>
                                <div>
                                    <p class="text-gray-600 text-xs">Kapasitas</p>
                                    <p class="font-bold">{{ $facility->kapasitas }} orang</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-2xl">📍</span>
                                <div>
                                    <p class="text-gray-600 text-xs">Lokasi</p>
                                    <p class="font-bold text-xs">{{ Str::limit($facility->alamat, 20) }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Price -->
                        <div class="border-t pt-4 mb-4">
                            <p class="text-gray-600 text-sm">Harga per hari</p>
                            <p class="text-3xl font-bold text-green-600">Rp {{ number_format($facility->harga_per_hari, 0, ',', '.') }}</p>
                        </div>

                        <!-- Button -->
                        <a href="{{ route('customer.facilities.show', $facility->id) }}"
                           class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                            Lihat Detail →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- View All Button -->
        <div class="text-center">
            <a href="{{ route('customer.facilities.index') }}" class="inline-block border-2 border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white font-bold py-3 px-8 rounded-lg transition">
                Lihat Semua Fasilitas
            </a>
        </div>
    @endif
</div>

<!-- Features Section -->
<div class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-gray-900 text-center mb-12">Keunggulan Platform Kami</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <div class="text-5xl mb-4">🎯</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Mudah Digunakan</h3>
                <p class="text-gray-600">Platform kami dirancang untuk memudahkan Anda menemukan dan memesan fasilitas dalam beberapa klik</p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <div class="text-5xl mb-4">💰</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Harga Transparan</h3>
                <p class="text-gray-600">Lihat harga yang jelas tanpa biaya tersembunyi. Bayar sesuai dengan kebutuhan Anda</p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <div class="text-5xl mb-4">✓</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Persetujuan Cepat</h3>
                <p class="text-gray-600">Admin kami akan dengan cepat meninjau dan menyetujui pemesanan fasilitas Anda</p>
            </div>
        </div>
    </div>
</div>

<!-- Categories Section -->
<div class="container mx-auto px-4 py-16">
    <h2 class="text-4xl font-bold text-gray-900 text-center mb-12">Kategori Fasilitas</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($categories as $category)
            <a href="{{ route('customer.facilities.index', ['category_id' => $category->id]) }}"
               class="bg-white rounded-lg shadow hover:shadow-lg transition p-6 text-center group">
                <div class="text-6xl mb-4 group-hover:scale-110 transition">{{ $category->icon }}</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600">{{ $category->nama }}</h3>
                <p class="text-gray-600 text-sm">{{ Str::limit($category->deskripsi, 60) }}</p>
            </a>
        @endforeach
    </div>
</div>

<!-- CTA Section -->
<div class="bg-blue-600 text-white py-16">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-4">Siap Memesan Fasilitas?</h2>
        <p class="text-xl text-blue-100 mb-8">Bergabunglah dengan ribuan pengguna yang telah mempercayai platform kami</p>

        @auth
            <a href="{{ route('customer.facilities.index') }}" class="inline-block bg-white text-blue-600 font-bold py-3 px-8 rounded-lg hover:bg-gray-100 transition">
                Mulai Cari Fasilitas
            </a>
        @else
            <a href="{{ route('register') }}" class="inline-block bg-white text-blue-600 font-bold py-3 px-8 rounded-lg hover:bg-gray-100 transition">
                Daftar Gratis Sekarang
            </a>
        @endauth
    </div>
</div>

<!-- Info Section -->
<div class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold text-blue-600 mb-2">{{ $totalFacilities ?? 0 }}</div>
                <p class="text-gray-600">Fasilitas Tersedia</p>
            </div>
            <div>
                <div class="text-4xl font-bold text-blue-600 mb-2">{{ $totalCategories ?? 0 }}</div>
                <p class="text-gray-600">Kategori Fasilitas</p>
            </div>
            <div>
                <div class="text-4xl font-bold text-blue-600 mb-2">{{ $totalBookings ?? 0 }}</div>
                <p class="text-gray-600">Pemesanan Berhasil</p>
            </div>
            <div>
                <div class="text-4xl font-bold text-blue-600 mb-2">{{ $totalUsers ?? 0 }}</div>
                <p class="text-gray-600">Pengguna Terdaftar</p>
            </div>
        </div>
    </div>
</div>

<style>
    .container {
        max-width: 1200px;
    }
</style>
@endsection
