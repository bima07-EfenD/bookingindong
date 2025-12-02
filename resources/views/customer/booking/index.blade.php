@extends('layouts.app')

@section('title', 'Pemesanan Saya')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Pemesanan Saya</h1>
        <p class="text-gray-600 mt-2">Kelola semua pemesanan fasilitas Anda</p>
    </div>

    <!-- Alert Messages -->
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form action="{{ route('booking.index') }}" method="GET" class="flex gap-4">
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
            </select>

            <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Filter
            </button>

            <a href="{{ route('customer.facilities.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Pesan Fasilitas Baru
            </a>
        </form>
    </div>

    <!-- Bookings List -->
    @if($bookings->count())
        <div class="grid grid-cols-1 gap-4">
            @foreach($bookings as $booking)
                <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">{{ $booking->facility->nama ?? 'N/A' }}</h3>
                            <p class="text-gray-600">{{ $booking->facility->category->nama ?? 'N/A' }} • {{ $booking->tanggal_mulai->format('d M Y') }} s/d {{ $booking->tanggal_selesai->format('d M Y') }}</p>
                        </div>
                        <div class="text-right">
                            @if($booking->status == 'pending')
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium block">
                                    ⏳ Pending
                                </span>
                            @elseif($booking->status == 'approved')
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium block">
                                    ✓ Disetujui
                                </span>
                            @elseif($booking->status == 'cancelled')
                                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium block">
                                    ✗ Dibatalkan
                                </span>
                            @else
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium block">
                                    ✓ Selesai
                                </span>
                            @endif
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Details -->
                    <div class="grid grid-cols-5 gap-4 mb-4">
                        <div>
                            <p class="text-sm text-gray-600">Jumlah Hari</p>
                            <p class="font-semibold">{{ $booking->jumlah_hari }} hari</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Tipe Penyewa</p>
                            <p class="font-semibold">{{ $booking->tipe_penyewa }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Harga Per Hari</p>
                            <p class="font-semibold">Rp {{ number_format($booking->harga_per_hari, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Total Harga</p>
                            <p class="font-bold text-lg text-green-600">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Tanggal Pesan</p>
                            <p class="font-semibold">{{ $booking->created_at->format('d M Y') }}</p>
                        </div>
                    </div>

                    <!-- Catatan -->
                    @if($booking->catatan)
                        <div class="bg-gray-50 p-3 rounded mb-4 text-sm">
                            <p class="text-gray-600"><strong>Catatan:</strong> {{ $booking->catatan }}</p>
                        </div>
                    @endif

                    <!-- Approval Note -->
                    @if($booking->approval_note && $booking->status != 'pending')
                        <div class="bg-blue-50 border border-blue-200 p-3 rounded mb-4 text-sm">
                            <p class="text-gray-600"><strong>Catatan Admin:</strong> {{ $booking->approval_note }}</p>
                        </div>
                    @endif

                    <!-- Actions -->
                    <div class="flex gap-2">
                        <a href="{{ route('booking.show', $booking->id) }}"
                           class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Lihat Detail
                        </a>

                        @if($booking->status == 'pending')
                            <a href="{{ route('booking.edit', $booking->id) }}"
                               class="flex-1 text-center bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                                Edit
                            </a>

                            <form action="{{ route('booking.destroy', $booking->id) }}" method="POST" class="flex-1"
                                  onsubmit="return confirm('Yakin ingin membatalkan pemesanan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                    Batal
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $bookings->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <p class="text-gray-500 text-xl mb-4">Anda belum memiliki pemesanan</p>
            <a href="{{ route('customer.facilities.index') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                Pesan Fasilitas Sekarang
            </a>
        </div>
    @endif
</div>

<style>
    .container {
        max-width: 1200px;
    }
</style>
@endsection
