@extends('layouts.app')

@section('title', 'Detail Pemesanan')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('booking.index') }}" class="text-blue-600 hover:text-blue-900">← Kembali</a>
        <h1 class="text-3xl font-bold text-gray-900 mt-2">Detail Pemesanan #{{ $booking->id }}</h1>
    </div>

    <!-- Content -->
    <div class="grid grid-cols-3 gap-8">
        <!-- Left: Details -->
        <div class="col-span-2">
            <!-- Fasilitas Info -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Informasi Fasilitas</h3>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Nama Fasilitas</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $booking->facility->nama ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Kategori</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $booking->facility->category->nama ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Kapasitas</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $booking->facility->kapasitas }} orang</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Alamat</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $booking->facility->alamat }}</p>
                    </div>
                </div>
            </div>

            <!-- Booking Info -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Informasi Pemesanan</h3>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Mulai Sewa</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $booking->tanggal_mulai->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Selesai Sewa</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $booking->tanggal_selesai->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Jumlah Hari</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $booking->jumlah_hari }} hari</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tipe Penyewa</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $booking->tipe_penyewa }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Pesan Dibuat</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $booking->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status Saat Ini</p>
                        <p class="text-lg font-semibold">
                            @if($booking->status == 'pending')
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm">Pending</span>
                            @elseif($booking->status == 'approved')
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Disetujui</span>
                            @elseif($booking->status == 'cancelled')
                                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm">Dibatalkan</span>
                            @else
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">Selesai</span>
                            @endif
                        </p>
                    </div>
                </div>

                @if($booking->catatan)
                    <hr class="my-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Catatan Tambahan</p>
                        <p class="text-gray-900 bg-gray-50 p-3 rounded">{{ $booking->catatan }}</p>
                    </div>
                @endif
            </div>

            <!-- Pricing -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Rincian Harga</h3>

                <div class="flex justify-between items-center mb-3 pb-3 border-b">
                    <span class="text-gray-700">Harga Per Hari</span>
                    <span class="font-semibold">Rp {{ number_format($booking->harga_per_hari, 0, ',', '.') }}</span>
                </div>

                <div class="flex justify-between items-center pt-3">
                    <span class="text-lg font-bold text-gray-900">Total Harga</span>
                    <span class="text-2xl font-bold text-green-600">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Right: Status & Actions -->
        <div>
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Status Pemesanan</h3>

                <div class="mb-4">
                    @if($booking->status == 'pending')
                        <div class="p-4 bg-yellow-50 border border-yellow-200 rounded">
                            <p class="text-yellow-800 font-semibold">⏳ Menunggu Persetujuan</p>
                            <p class="text-sm text-yellow-700 mt-1">Admin sedang meninjau pemesanan Anda</p>
                        </div>
                    @elseif($booking->status == 'approved')
                        <div class="p-4 bg-green-50 border border-green-200 rounded">
                            <p class="text-green-800 font-semibold">✓ Pemesanan Disetujui</p>
                            <p class="text-sm text-green-700 mt-1">Fasilitas sudah dikonfirmasi untuk tanggal tersebut</p>
                        </div>
                    @elseif($booking->status == 'cancelled')
                        <div class="p-4 bg-red-50 border border-red-200 rounded">
                            <p class="text-red-800 font-semibold">✗ Pemesanan Dibatalkan</p>
                            <p class="text-sm text-red-700 mt-1">Pemesanan tidak dapat dilanjutkan</p>
                        </div>
                    @else
                        <div class="p-4 bg-blue-50 border border-blue-200 rounded">
                            <p class="text-blue-800 font-semibold">✓ Pemesanan Selesai</p>
                            <p class="text-sm text-blue-700 mt-1">Terima kasih telah menggunakan layanan kami</p>
                        </div>
                    @endif
                </div>

                @if($booking->approval_note)
                    <div class="p-4 bg-blue-50 border border-blue-200 rounded">
                        <p class="text-sm text-gray-600 font-semibold mb-2">Catatan dari Admin</p>
                        <p class="text-sm text-gray-900">{{ $booking->approval_note }}</p>
                    </div>
                @endif
            </div>

            <!-- Timeline -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Timeline</h3>

                <div class="space-y-4">
                    <div class="flex gap-3">
                        <div class="flex-shrink-0">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-600 text-white text-sm">✓</span>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Pemesanan Dibuat</p>
                            <p class="text-sm text-gray-600">{{ $booking->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>

                    @if($booking->status != 'pending')
                        <div class="flex gap-3">
                            <div class="flex-shrink-0">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full {{ $booking->status == 'cancelled' ? 'bg-red-600' : 'bg-green-600' }} text-white text-sm">
                                    {{ $booking->status == 'cancelled' ? '✗' : '✓' }}
                                </span>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">
                                    {{ $booking->status == 'cancelled' ? 'Pemesanan Dibatalkan' : 'Pemesanan Disetujui' }}
                                </p>
                                <p class="text-sm text-gray-600">{{ $booking->updated_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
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
