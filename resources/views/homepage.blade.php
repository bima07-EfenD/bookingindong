@extends('layouts.app')

@section('title', 'Platform Penyewaan Fasilitas Publik')

@section('content')
    <!-- Hero Section with Animation -->
    <div
        class="relative py-24 overflow-hidden text-white bg-gradient-to-br from-indigo-900 via-blue-800 to-purple-900 md:py-32">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div
                class="absolute top-0 left-0 bg-blue-500 rounded-full w-96 h-96 mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
            </div>
            <div
                class="absolute top-0 right-0 bg-purple-500 rounded-full w-96 h-96 mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000">
            </div>
            <div
                class="absolute bottom-0 bg-pink-500 rounded-full left-1/2 w-96 h-96 mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000">
            </div>
        </div>

        <div class="container relative z-10 px-4 mx-auto text-center">
            <div class="animate-fade-in-down">
                <h1 class="mb-6 text-5xl font-extrabold leading-tight md:text-7xl">
                    Sewa <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-blue-300 to-purple-300">Fasilitas</span><br>
                    Impian Anda
                </h1>
                <p class="max-w-3xl mx-auto mb-10 text-xl text-blue-100 md:text-2xl">
                    Gedung olahraga, ruang event, dan fasilitas lainnya untuk segala kebutuhan acara Anda
                </p>
            </div>

            @auth
                <div class="animate-fade-in-up">
                    <a href="{{ route('customer.facilities.index') }}"
                        class="inline-flex items-center gap-2 px-10 py-4 font-bold text-blue-600 transition-all duration-300 bg-white rounded-full shadow-2xl hover:bg-gray-100 hover:scale-105">
                        <span>Jelajahi Fasilitas</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6">
                            </path>
                        </svg>
                    </a>
                </div>
            @else
                <div class="flex flex-wrap justify-center gap-4 animate-fade-in-up">
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center gap-2 px-10 py-4 font-bold text-blue-600 transition-all duration-300 bg-white rounded-full shadow-2xl hover:bg-gray-100 hover:scale-105">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center gap-2 px-10 py-4 font-bold text-white transition-all duration-300 rounded-full shadow-2xl bg-gradient-to-r from-blue-500 to-purple-500 hover:from-blue-600 hover:to-purple-600 hover:scale-105">
                        Daftar Sekarang
                    </a>
                </div>
            @endauth

            <!-- Quick Stats -->
            <div class="grid max-w-4xl grid-cols-2 gap-4 mx-auto mt-16 md:grid-cols-4">
                <div class="p-4 transition bg-white/10 backdrop-blur-lg rounded-2xl hover:bg-white/20">
                    <div class="text-3xl font-bold">{{ $totalFacilities ?? 0 }}+</div>
                    <div class="text-sm text-blue-200">Fasilitas</div>
                </div>
                <div class="p-4 transition bg-white/10 backdrop-blur-lg rounded-2xl hover:bg-white/20">
                    <div class="text-3xl font-bold">{{ $totalCategories ?? 0 }}+</div>
                    <div class="text-sm text-blue-200">Kategori</div>
                </div>
                <div class="p-4 transition bg-white/10 backdrop-blur-lg rounded-2xl hover:bg-white/20">
                    <div class="text-3xl font-bold">{{ $totalBookings ?? 0 }}+</div>
                    <div class="text-sm text-blue-200">Booking</div>
                </div>
                <div class="p-4 transition bg-white/10 backdrop-blur-lg rounded-2xl hover:bg-white/20">
                    <div class="text-3xl font-bold">{{ $totalUsers ?? 0 }}+</div>
                    <div class="text-sm text-blue-200">Pengguna</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Facilities Section -->
    <div class="container px-4 py-20 mx-auto">
        <div class="mb-16 text-center">
            <span class="inline-block px-4 py-2 mb-4 text-sm font-bold text-blue-600 bg-blue-100 rounded-full">PILIHAN
                TERBAIK</span>
            <h2 class="mb-4 text-4xl font-extrabold text-gray-900 md:text-5xl">Fasilitas Unggulan</h2>
            <p class="max-w-2xl mx-auto text-lg text-gray-600">Jelajahi koleksi fasilitas premium kami untuk acara dan
                kegiatan Anda</p>
        </div>

        @if ($facilities->count())
            <div class="grid grid-cols-1 gap-8 mb-12 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($facilities as $facility)
                    <div
                        class="overflow-hidden transition-all duration-500 transform bg-white shadow-lg group rounded-2xl hover:shadow-2xl hover:-translate-y-2">
                        <!-- Image with Overlay -->
                        <div class="relative h-64 overflow-hidden">
                            @if ($facility->gambar)
                                <img src="{{ asset('storage/' . $facility->gambar) }}" alt="{{ $facility->nama }}"
                                    class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-110">
                            @else
                                <div
                                    class="flex items-center justify-center w-full h-full bg-gradient-to-br from-blue-400 via-purple-400 to-pink-400">
                                    <span class="text-6xl text-white">🏢</span>
                                </div>
                            @endif

                            <!-- Category Badge on Image -->
                            <div class="absolute top-4 left-4">
                                <span
                                    class="px-4 py-2 text-xs font-bold text-blue-800 rounded-full shadow-lg bg-white/95 backdrop-blur-sm">
                                    {{ $facility->category->nama ?? 'N/A' }}
                                </span>
                            </div>

                            <!-- Price Badge on Image -->
                            <div class="absolute top-4 right-4">
                                <div
                                    class="px-4 py-2 text-white rounded-full shadow-lg bg-gradient-to-r from-green-500 to-emerald-600">
                                    <p class="text-xs font-semibold">Mulai dari</p>
                                    <p class="text-sm font-bold">Rp
                                        {{ number_format($facility->harga_per_hari, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <!-- Title -->
                            <h3 class="mb-3 text-2xl font-bold text-gray-900 transition group-hover:text-blue-600">
                                {{ $facility->nama }}</h3>

                            <!-- Description -->
                            <p class="mb-4 text-sm text-gray-600 line-clamp-2">{{ Str::limit($facility->deskripsi, 100) }}
                            </p>

                            <!-- Info Grid with Icons -->
                            <div class="mb-6 space-y-3">
                                <div class="flex items-center gap-3 text-sm">
                                    <div class="flex items-center justify-center w-10 h-10 bg-blue-100 rounded-full">
                                        <span class="text-xl">👥</span>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Kapasitas</p>
                                        <p class="font-bold text-gray-900">{{ $facility->kapasitas }} orang</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 text-sm">
                                    <div class="flex items-center justify-center w-10 h-10 bg-purple-100 rounded-full">
                                        <span class="text-xl">📍</span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-xs text-gray-500">Lokasi</p>
                                        <p class="text-xs font-bold text-gray-900">{{ Str::limit($facility->alamat, 25) }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Button -->
                            <a href="{{ route('customer.facilities.show', $facility->id) }}"
                                class="block w-full px-4 py-3 font-bold text-center text-white transition-all duration-300 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 rounded-xl group-hover:shadow-lg">
                                Lihat Detail & Pesan
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- View All Button -->
            <div class="text-center">
                <a href="{{ route('customer.facilities.index') }}"
                    class="inline-flex items-center gap-2 px-10 py-4 font-bold text-blue-600 transition-all duration-300 border-2 border-blue-600 rounded-full shadow-lg hover:bg-blue-600 hover:text-white hover:scale-105 hover:shadow-xl">
                    <span>Lihat Semua Fasilitas</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3">
                        </path>
                    </svg>
                </a>
            </div>
        @endif
    </div>

    <!-- Features Section -->
    <div class="relative py-20 bg-gradient-to-b from-gray-50 to-white">
        <div class="container px-4 mx-auto">
            <div class="mb-16 text-center">
                <span
                    class="inline-block px-4 py-2 mb-4 text-sm font-bold text-purple-600 bg-purple-100 rounded-full">KENAPA
                    KAMI?</span>
                <h2 class="mb-4 text-4xl font-extrabold text-gray-900 md:text-5xl">Keunggulan Platform Kami</h2>
                <p class="max-w-2xl mx-auto text-lg text-gray-600">Pengalaman booking yang mudah, cepat, dan terpercaya</p>
            </div>

            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                <!-- Feature 1 -->
                <div
                    class="relative p-8 overflow-hidden text-center transition-all duration-300 bg-white shadow-lg group rounded-2xl hover:shadow-2xl hover:-translate-y-2">
                    <div
                        class="absolute inset-0 transition-opacity opacity-0 bg-gradient-to-br from-blue-500/5 to-purple-500/5 group-hover:opacity-100">
                    </div>
                    <div class="relative">
                        <div
                            class="inline-flex items-center justify-center w-20 h-20 mb-6 text-4xl text-white transition-transform shadow-lg bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl group-hover:scale-110">
                            🎯
                        </div>
                        <h3 class="mb-4 text-2xl font-bold text-gray-900">Mudah Digunakan</h3>
                        <p class="leading-relaxed text-gray-600">Platform kami dirancang intuitif untuk memudahkan Anda
                            menemukan dan memesan fasilitas hanya dalam beberapa klik</p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div
                    class="relative p-8 overflow-hidden text-center transition-all duration-300 bg-white shadow-lg group rounded-2xl hover:shadow-2xl hover:-translate-y-2">
                    <div
                        class="absolute inset-0 transition-opacity opacity-0 bg-gradient-to-br from-green-500/5 to-emerald-500/5 group-hover:opacity-100">
                    </div>
                    <div class="relative">
                        <div
                            class="inline-flex items-center justify-center w-20 h-20 mb-6 text-4xl text-white transition-transform shadow-lg bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl group-hover:scale-110">
                            💰
                        </div>
                        <h3 class="mb-4 text-2xl font-bold text-gray-900">Harga Transparan</h3>
                        <p class="leading-relaxed text-gray-600">Lihat harga yang jelas tanpa biaya tersembunyi. Bayar
                            sesuai dengan kebutuhan dan anggaran Anda</p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div
                    class="relative p-8 overflow-hidden text-center transition-all duration-300 bg-white shadow-lg group rounded-2xl hover:shadow-2xl hover:-translate-y-2">
                    <div
                        class="absolute inset-0 transition-opacity opacity-0 bg-gradient-to-br from-purple-500/5 to-pink-500/5 group-hover:opacity-100">
                    </div>
                    <div class="relative">
                        <div
                            class="inline-flex items-center justify-center w-20 h-20 mb-6 text-4xl text-white transition-transform shadow-lg bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl group-hover:scale-110">
                            ⚡
                        </div>
                        <h3 class="mb-4 text-2xl font-bold text-gray-900">Persetujuan Cepat</h3>
                        <p class="leading-relaxed text-gray-600">Admin kami akan dengan cepat meninjau dan menyetujui
                            pemesanan fasilitas Anda dalam waktu singkat</p>
                    </div>
                </div>
            </div>

            <!-- Additional Benefits -->
            <div class="grid grid-cols-2 gap-6 mt-12 md:grid-cols-4">
                <div class="p-6 text-center bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl">
                    <div class="mb-2 text-3xl">🔒</div>
                    <p class="font-bold text-gray-900">Aman & Terpercaya</p>
                </div>
                <div class="p-6 text-center bg-gradient-to-br from-green-50 to-green-100 rounded-xl">
                    <div class="mb-2 text-3xl">📱</div>
                    <p class="font-bold text-gray-900">Responsif Mobile</p>
                </div>
                <div class="p-6 text-center bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl">
                    <div class="mb-2 text-3xl">💬</div>
                    <p class="font-bold text-gray-900">Dukungan 24/7</p>
                </div>
                <div class="p-6 text-center bg-gradient-to-br from-pink-50 to-pink-100 rounded-xl">
                    <div class="mb-2 text-3xl">⭐</div>
                    <p class="font-bold text-gray-900">Review Terbaik</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Section -->
    <div class="container px-4 py-20 mx-auto">
        <div class="mb-16 text-center">
            <span
                class="inline-block px-4 py-2 mb-4 text-sm font-bold text-blue-600 bg-blue-100 rounded-full">KATEGORI</span>
            <h2 class="mb-4 text-4xl font-extrabold text-gray-900 md:text-5xl">Jelajahi Berdasarkan Kategori</h2>
            <p class="max-w-2xl mx-auto text-lg text-gray-600">Temukan fasilitas yang sesuai dengan kebutuhan acara Anda
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($categories as $category)
                <a href="{{ route('customer.facilities.index', ['category_id' => $category->id]) }}"
                    class="relative p-8 overflow-hidden text-center transition-all duration-300 shadow-lg group bg-gradient-to-br from-white to-gray-50 rounded-2xl hover:shadow-2xl hover:-translate-y-1">
                    <!-- Background Gradient Effect -->
                    <div
                        class="absolute inset-0 transition-all duration-300 bg-gradient-to-br from-blue-500/0 to-purple-500/0 group-hover:from-blue-500/10 group-hover:to-purple-500/10">
                    </div>

                    <div class="relative">
                        <!-- Icon with Background -->
                        <div
                            class="inline-flex items-center justify-center w-24 h-24 mb-6 transition-all duration-300 shadow-lg bg-gradient-to-br from-blue-100 to-purple-100 rounded-2xl group-hover:scale-110 group-hover:rotate-6">
                            <span class="text-5xl">{{ $category->icon }}</span>
                        </div>

                        <h3 class="mb-3 text-2xl font-bold text-gray-900 transition-colors group-hover:text-blue-600">
                            {{ $category->nama }}
                        </h3>
                        <p class="text-sm leading-relaxed text-gray-600">{{ Str::limit($category->deskripsi, 80) }}</p>

                        <!-- Arrow Icon -->
                        <div
                            class="inline-flex items-center mt-4 text-sm font-semibold text-blue-600 transition-all group-hover:gap-2">
                            <span>Lihat Fasilitas</span>
                            <svg class="w-4 h-4 transition-transform transform group-hover:translate-x-1" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- CTA Section -->
    <div class="relative py-20 overflow-hidden text-white bg-gradient-to-br from-blue-600 via-purple-600 to-pink-600">
        <!-- Animated Background -->
        <div class="absolute inset-0 overflow-hidden">
            <div
                class="absolute top-0 left-0 rounded-full w-96 h-96 bg-white/10 mix-blend-overlay filter blur-3xl animate-blob">
            </div>
            <div
                class="absolute bottom-0 right-0 rounded-full w-96 h-96 bg-white/10 mix-blend-overlay filter blur-3xl animate-blob animation-delay-2000">
            </div>
        </div>

        <div class="container relative z-10 px-4 mx-auto text-center">
            <div class="max-w-4xl mx-auto">
                <h2 class="mb-6 text-4xl font-extrabold leading-tight md:text-5xl">
                    Siap Mewujudkan Acara Impian Anda?
                </h2>
                <p class="mb-10 text-xl leading-relaxed text-blue-100 md:text-2xl">
                    Bergabunglah dengan ribuan pengguna yang telah mempercayai platform kami untuk booking fasilitas terbaik
                </p>

                @auth
                    <a href="{{ route('customer.facilities.index') }}"
                        class="inline-flex items-center gap-3 px-10 py-4 font-bold text-blue-600 transition-all duration-300 bg-white rounded-full shadow-2xl hover:bg-gray-100 hover:scale-105">
                        <span>Mulai Cari Fasilitas</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                @else
                    <div class="flex flex-col justify-center gap-4 sm:flex-row">
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center gap-3 px-10 py-4 font-bold text-blue-600 transition-all duration-300 bg-white rounded-full shadow-2xl hover:bg-gray-100 hover:scale-105">
                            <span>Daftar Gratis Sekarang</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                                </path>
                            </svg>
                        </a>
                        <a href="{{ route('customer.facilities.index') }}"
                            class="inline-flex items-center gap-3 px-10 py-4 font-bold text-white transition-all duration-300 border-2 border-white rounded-full shadow-2xl bg-blue-500/20 backdrop-blur-sm hover:bg-white hover:text-blue-600">
                            <span>Lihat Fasilitas</span>
                        </a>
                    </div>
                @endauth

                <!-- Trust Indicators -->
                <div class="flex flex-wrap justify-center gap-8 mt-12 text-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span>Tanpa Biaya Tersembunyi</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span>Proses Cepat & Mudah</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span>Dukungan 24/7</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .container {
            max-width: 1200px;
        }

        /* Animation Keyframes */
        @keyframes blob {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }
        }

        @keyframes fade-in-down {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fade-in-up {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-blob {
            animation: blob 7s infinite;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }

        .animate-fade-in-down {
            animation: fade-in-down 1s ease-out;
        }

        .animate-fade-in-up {
            animation: fade-in-up 1s ease-out 0.3s both;
        }

        /* Line Clamp */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Smooth Scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Custom Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
@endsection
