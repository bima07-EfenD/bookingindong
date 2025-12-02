<x-guest-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Pemesanan') }}
            </h2>
            <a href="{{ route('admin.bookings.index') }}" class="text-blue-600 hover:text-blue-900">← Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Detail Pemesanan #{{ $booking->id }}</h1>
            </div>

            <!-- Detail Section -->
            <div class="grid grid-cols-3 gap-6 mb-8">
                <!-- Left: Main Info -->
                <div class="col-span-2">
                    <!-- Booking Info -->
                    <div class="bg-white rounded-lg shadow p-6 mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Informasi Pemesanan</h3>

                        @php
                            $mulai = \Carbon\Carbon::parse($booking->tanggal_mulai);
                            $selesai = \Carbon\Carbon::parse($booking->tanggal_selesai);
                            $hariBenar = abs($selesai->diffInDays($mulai)) + 1;
                        @endphp

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <p class="text-sm text-gray-600">Fasilitas</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $booking->facility->nama ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Kategori</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $booking->facility->category->nama ?? 'N/A' }}</p>
                            </div>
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
                                <p class="text-lg font-semibold text-gray-900">{{ $hariBenar }} hari</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Tipe Penyewa</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $booking->tipe_penyewa }}</p>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div>
                            <p class="text-sm text-gray-600 mb-2">Catatan</p>
                            <p class="text-gray-900 bg-gray-50 p-3 rounded">
                                {{ $booking->catatan ?? 'Tidak ada catatan' }}
                            </p>
                        </div>
                    </div>

                    <!-- Penyewa Info -->
                    <div class="bg-white rounded-lg shadow p-6 mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Informasi Penyewa</h3>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Nama</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $booking->user->name ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Email</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $booking->user->email ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Telepon</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $booking->user->phone ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Tanggal Pemesanan</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $booking->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Info -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Rincian Harga</h3>

                        <div class="flex justify-between items-center mb-3 pb-3 border-b">
                            <span class="text-gray-700">Harga Per Hari</span>
                            <span class="font-semibold">Rp {{ number_format($booking->harga_per_hari, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex justify-between items-center mb-3 pb-3 border-b">
                            <span class="text-gray-700">Jumlah Hari</span>
                            @php
                                $mulai = \Carbon\Carbon::parse($booking->tanggal_mulai);
                                $selesai = \Carbon\Carbon::parse($booking->tanggal_selesai);
                                $hariHitung = abs($selesai->diffInDays($mulai)) + 1;
                                $totalBenar = $booking->harga_per_hari * $hariHitung;
                            @endphp
                            <span class="font-semibold">{{ $hariHitung }} hari</span>
                        </div>

                        <div class="flex justify-between items-center pt-3">
                            <span class="text-lg font-bold text-gray-900">Total Bayar</span>
                            <span class="text-2xl font-bold text-green-600">Rp {{ number_format($totalBenar, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Status & Actions -->
                <div>
                    <!-- Status Card -->
                    <div class="bg-white rounded-lg shadow p-6 mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Status</h3>

                        <div class="mb-4">
                            @if($booking->status == 'pending')
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium block text-center">
                                    Pending (Menunggu Persetujuan)
                                </span>
                            @elseif($booking->status == 'approved')
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium block text-center">
                                    Disetujui
                                </span>
                            @elseif($booking->status == 'cancelled')
                                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium block text-center">
                                    Dibatalkan
                                </span>
                            @else
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium block text-center">
                                    Selesai
                                </span>
                            @endif
                        </div>

                        @if($booking->approval_note)
                            <div class="bg-blue-50 border border-blue-200 rounded p-3 mb-4">
                                <p class="text-sm text-gray-600 font-semibold mb-1">Catatan Persetujuan</p>
                                <p class="text-sm text-gray-900">{{ $booking->approval_note }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Action Buttons -->
                    @if($booking->status == 'pending')
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Tindakan</h3>

                            <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST" class="mb-4">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="status" value="approved">

                                <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan Persetujuan (Opsional)</label>
                                <textarea name="approval_note" rows="3"
                                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 mb-4"
                                          placeholder="Tulis catatan persetujuan di sini..."></textarea>

                                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded mb-2">
                                    ✓ Setujui Pemesanan
                                </button>
                            </form>

                            <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="status" value="cancelled">

                                <label class="block text-sm font-semibold text-gray-700 mb-2">Alasan Penolakan (Wajib)</label>
                                <textarea name="approval_note" rows="3" required
                                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 mb-4"
                                          placeholder="Tulis alasan penolakan..."></textarea>

                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                        onclick="return confirm('Yakin ingin menolak pemesanan ini?');">
                                    ✗ Tolak Pemesanan
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="bg-white rounded-lg shadow p-6 mb-6">
                            <p class="text-gray-600 text-center">
                                Pemesanan sudah {{ $booking->status == 'approved' ? 'disetujui' : 'diselesaikan' }}
                            </p>
                        </div>
                    @endif

                    <!-- Kembali ke Booking List Button -->
                    <div class="bg-white rounded-lg shadow p-6 mt-6">
                        <a href="{{ route('admin.bookings.index') }}" class="w-full block bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-center">
                            ← Kembali ke Daftar Pemesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
