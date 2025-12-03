@extends('layouts.customer')

@section('title', 'Customer Dashboard')

@section('content')
    <!-- Hero Welcome Section -->
    <div class="py-12 mb-8 text-white bg-gradient-to-r from-blue-600 to-cyan-600">
        <div class="container px-4 mx-auto">
            <div class="flex flex-col items-center justify-between md:flex-row">
                <div class="mb-6 md:mb-0">
                    <h1 class="mb-3 text-4xl font-bold md:text-5xl">
                        Selamat Datang, {{ auth()->user()->name }}! 👋
                    </h1>
                    <p class="text-lg text-blue-100">
                        Kelola booking dan temukan fasilitas terbaik untuk kebutuhan Anda
                    </p>
                </div>
                <div class="flex gap-4">
                    <a href="{{ route('customer.facilities.index') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 font-bold text-blue-600 transition-all duration-300 bg-white shadow-lg rounded-xl hover:bg-blue-50 hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Cari Fasilitas
                    </a>
                    <a href="{{ route('booking.create') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 font-bold text-white transition-all duration-300 bg-blue-500 shadow-lg rounded-xl hover:bg-blue-400 hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Booking Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container px-4 pb-8 mx-auto">

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-3">
            <!-- Total Booking -->
            <div
                class="relative overflow-hidden transition-all duration-300 bg-white shadow-xl rounded-2xl group hover:shadow-2xl">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-cyan-500/5"></div>
                <div class="relative p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="p-4 transition-transform duration-300 shadow-lg bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl group-hover:scale-110">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                </path>
                            </svg>
                        </div>
                        <span class="text-5xl opacity-10">📋</span>
                    </div>
                    <div>
                        <p class="mb-1 text-sm font-semibold tracking-wide text-gray-500 uppercase">Total Booking</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $totalBookings }}</p>
                        <p class="mt-2 text-xs text-blue-600">Semua waktu</p>
                    </div>
                </div>
            </div>

            <!-- Booking Active -->
            <div
                class="relative overflow-hidden transition-all duration-300 bg-white shadow-xl rounded-2xl group hover:shadow-2xl">
                <div class="absolute inset-0 bg-gradient-to-br from-green-500/5 to-emerald-500/5"></div>
                <div class="relative p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="p-4 transition-transform duration-300 shadow-lg bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl group-hover:scale-110">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="text-5xl opacity-10">✅</span>
                    </div>
                    <div>
                        <p class="mb-1 text-sm font-semibold tracking-wide text-gray-500 uppercase">Booking Aktif</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $activeBookings }}</p>
                        <p class="mt-2 text-xs text-green-600">Sedang berlangsung</p>
                    </div>
                </div>
            </div>

            <!-- Total Spent -->
            <div
                class="relative overflow-hidden transition-all duration-300 bg-white shadow-xl rounded-2xl group hover:shadow-2xl">
                <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/5 to-orange-500/5"></div>
                <div class="relative p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="p-4 transition-transform duration-300 shadow-lg bg-gradient-to-br from-yellow-500 to-orange-600 rounded-xl group-hover:scale-110">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                        <span class="text-5xl opacity-10">💰</span>
                    </div>
                    <div>
                        <p class="mb-1 text-sm font-semibold tracking-wide text-gray-500 uppercase">Total Pembayaran</p>
                        <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
                        <p class="mt-2 text-xs text-yellow-600">Total pengeluaran</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="overflow-hidden bg-white shadow-xl rounded-2xl">
            <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="flex items-center gap-2 text-2xl font-bold text-gray-900">
                            <span>📅</span>
                            Booking Terbaru
                        </h3>
                        <p class="mt-1 text-sm text-gray-600">Lihat riwayat booking terkini Anda</p>
                    </div>
                    <a href="{{ route('booking.index') }}"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-semibold py-2.5 px-5 rounded-xl hover:from-blue-700 hover:to-cyan-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                        Lihat Semua
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gradient-to-r from-gray-50 to-gray-100">
                                <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-700 uppercase">
                                    <div class="flex items-center gap-2">
                                        <span>🏢</span>
                                        Fasilitas
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-700 uppercase">
                                    <div class="flex items-center gap-2">
                                        <span>📅</span>
                                        Tanggal
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-700 uppercase">
                                    <div class="flex items-center gap-2">
                                        <span>⏰</span>
                                        Jam
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-700 uppercase">
                                    <div class="flex items-center gap-2">
                                        <span>📊</span>
                                        Status
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-700 uppercase">
                                    <div class="flex items-center gap-2">
                                        <span>💰</span>
                                        Total
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($recentBookings as $booking)
                                <tr class="transition-colors duration-150 hover:bg-blue-50/50">
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-gray-900">{{ $booking->facility->nama }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-gray-700">{{ $booking->tanggal_booking }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-700">
                                            {{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }} -
                                            {{ \Carbon\Carbon::parse($booking->jam_selesai)->format('H:i') }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-3 py-1.5 inline-flex items-center text-xs font-bold rounded-full shadow-sm
                                                {{ $booking->status === 'approved'
                                                    ? 'bg-gradient-to-r from-green-500 to-emerald-600 text-white'
                                                    : ($booking->status === 'cancelled'
                                                        ? 'bg-gradient-to-r from-red-500 to-pink-600 text-white'
                                                        : 'bg-gradient-to-r from-yellow-500 to-orange-600 text-white') }}">
                                            @if ($booking->status === 'approved')
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                            @elseif($booking->status === 'cancelled')
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                            @else
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                            @endif
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-900">
                                            Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="mb-4 text-6xl">📭</div>
                                            <h4 class="mb-2 text-xl font-semibold text-gray-900">Belum ada booking</h4>
                                            <p class="mb-6 text-gray-600">Mulai booking fasilitas sekarang!</p>
                                            <a href="{{ route('customer.facilities.index') }}"
                                                class="inline-flex items-center gap-2 px-6 py-3 font-bold text-white transition-all duration-300 shadow-lg bg-gradient-to-r from-blue-600 to-cyan-600 rounded-xl hover:from-blue-700 hover:to-cyan-700">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                                </svg>
                                                Browse Fasilitas
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
