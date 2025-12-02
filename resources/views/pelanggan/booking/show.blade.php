<x-guest-layout>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <div class="flex min-h-screen">
        @include('layouts.pelanggan-sidebar')

        <div class="flex-1 p-6 bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
            <div class="max-w-3xl mx-auto">
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-3xl font-bold text-gray-900">Detail Pemesanan</h1>
                    <a href="{{ route('booking.index') }}"
                       class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                        ← Kembali
                    </a>
                </div>

                <!-- Status Badge -->
                <div class="mb-6">
                    @if($booking->status === 'pending')
                        <span class="px-4 py-2 inline-flex text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                            ⏳ Status: Menunggu Persetujuan
                        </span>
                    @elseif($booking->status === 'approved')
                        <span class="px-4 py-2 inline-flex text-sm font-semibold rounded-full bg-green-100 text-green-800">
                            ✓ Status: Disetujui
                        </span>
                    @elseif($booking->status === 'cancelled')
                        <span class="px-4 py-2 inline-flex text-sm font-semibold rounded-full bg-red-100 text-red-800">
                            ❌ Status: Dibatalkan
                        </span>
                    @endif
                </div>

                <!-- Main Content Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <!-- Card Content -->
                    <div class="p-6 space-y-6">

                        <!-- Fasilitas & Durasi (2 Column) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Fasilitas -->
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4">
                                <p class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Fasilitas</p>
                                <p class="text-lg font-bold text-gray-900 mt-2">{{ $booking->facility->nama }}</p>
                                <p class="text-sm text-gray-600 mt-1">{{ $booking->facility->category->nama ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-600 mt-2">📍 {{ $booking->facility->alamat }}</p>
                            </div>

                            <!-- Durasi -->
                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-4 flex flex-col justify-center">
                                <p class="text-xs font-semibold text-purple-600 uppercase tracking-wider">Durasi Sewa</p>
                                @php
                                    $mulai = $booking->tanggal_mulai instanceof \Carbon\Carbon ? $booking->tanggal_mulai : \Carbon\Carbon::parse($booking->tanggal_mulai);
                                    $selesai = $booking->tanggal_selesai instanceof \Carbon\Carbon ? $booking->tanggal_selesai : \Carbon\Carbon::parse($booking->tanggal_selesai);
                                    $jumlahHari = abs($selesai->diffInDays($mulai)) + 1;
                                @endphp
                                <p class="text-3xl font-bold text-purple-600 mt-2">{{ $jumlahHari }}</p>
                                <p class="text-sm text-gray-600">hari</p>
                            </div>
                        </div>

                        <!-- Tanggal (2 Column) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4">
                                <p class="text-xs font-semibold text-green-600 uppercase tracking-wider">Mulai</p>
                                <p class="text-2xl font-bold text-green-600 mt-2">{{ $mulai->format('d M Y') }}</p>
                                <p class="text-xs text-gray-600 mt-1">{{ $mulai->locale('id')->dayName }}</p>
                            </div>

                            <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-4">
                                <p class="text-xs font-semibold text-orange-600 uppercase tracking-wider">Selesai</p>
                                <p class="text-2xl font-bold text-orange-600 mt-2">{{ $selesai->format('d M Y') }}</p>
                                <p class="text-xs text-gray-600 mt-1">{{ $selesai->locale('id')->dayName }}</p>
                            </div>
                        </div>

                        <!-- Divider -->
                        <div class="border-t border-gray-200"></div>

                        <!-- Rincian Pembayaran (Compact) -->
                        <div class="space-y-3">
                            <p class="text-sm font-semibold text-gray-900">💰 Rincian Pembayaran:</p>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-700">Harga per Hari</span>
                                <span class="font-semibold">Rp {{ number_format($booking->harga_per_hari, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm pb-3 border-b border-gray-200">
                                <span class="text-gray-700">Jumlah Hari</span>
                                <span class="font-semibold">{{ $jumlahHari }} hari</span>
                            </div>
                            @php
                                $totalHargaBaru = (float)$booking->harga_per_hari * $jumlahHari;
                            @endphp
                            <div class="bg-blue-50 rounded-lg p-3 flex justify-between items-center">
                                <span class="font-bold text-gray-900">Total Pembayaran</span>
                                <span class="text-xl font-bold text-blue-600">Rp {{ number_format($totalHargaBaru, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Tipe Penyewa & Catatan (Compact) -->
                        @if($booking->catatan || $booking->tipe_penyewa)
                            <div class="bg-gray-50 rounded-lg p-4 space-y-2">
                                @if($booking->tipe_penyewa)
                                    <div>
                                        <p class="text-xs font-semibold text-gray-600">Tipe Penyewa</p>
                                        <p class="text-sm text-gray-900">{{ $booking->tipe_penyewa }}</p>
                                    </div>
                                @endif
                                @if($booking->catatan)
                                    <div>
                                        <p class="text-xs font-semibold text-gray-600">Catatan</p>
                                        <p class="text-sm text-gray-900">{{ $booking->catatan }}</p>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Action Buttons -->
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                        @if($booking->status === 'approved')
                            <div class="flex gap-3">
                                <form action="{{ route('customer.payment') }}" method="POST" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition">
                                        💳 Bayar Sekarang
                                    </button>
                                </form>
                                <button type="button" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition" id="delete-button-{{ $booking->id }}">
                                    ❌ Batalkan
                                </button>
                            </div>
                            <form id="delete-form-{{ $booking->id }}" action="{{ route('booking.destroy', $booking->id) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        @elseif($booking->status === 'pending')
                            <div class="flex gap-3">
                                <a href="{{ route('booking.edit', $booking->id) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition text-center">
                                    ✏️ Edit Pemesanan
                                </a>
                                <button type="button" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition" id="delete-button-{{ $booking->id }}">
                                    ❌ Batalkan
                                </button>
                            </div>
                            <form id="delete-form-{{ $booking->id }}" action="{{ route('booking.destroy', $booking->id) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        @elseif($booking->status === 'cancelled')
                            <div class="text-center">
                                <p class="text-sm text-gray-700 font-semibold">❌ Pemesanan telah dibatalkan</p>
                                <p class="text-xs text-gray-600 mt-1">Pemesanan ini tidak dapat diubah lagi</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script SweetAlert -->
    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: '✅ Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#16a34a'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: '❌ Error',
                text: '{{ session('error') }}',
                confirmButtonColor: '#dc2626'
            });
        @endif

        const deleteButton = document.getElementById('delete-button-{{ $booking->id }}');
        if (deleteButton) {
            deleteButton.addEventListener('click', function () {
                Swal.fire({
                    title: 'Batalkan Pemesanan?',
                    text: 'Pemesanan akan dihapus dan tidak dapat dikembalikan!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, batalkan!',
                    cancelButtonText: 'Tidak'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form-{{ $booking->id }}').submit();
                    }
                });
            });
        }
    </script>
</x-guest-layout>
