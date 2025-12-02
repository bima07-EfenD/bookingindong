<x-guest-layout>
    <head>
        <title>Bayar Booking</title>
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>

    <div class="flex min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
        @include('layouts.pelanggan-sidebar')

        <div class="flex-1 p-6 flex items-center justify-center">
            <div class="w-full max-w-md">
                <!-- Header -->
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Proses Pembayaran</h2>
                    <p class="text-xs text-gray-600 mt-1">Selesaikan pembayaran untuk booking Anda</p>
                </div>

                <!-- Main Card -->
                <div class="bg-white rounded-xl shadow-lg p-6">

                    <!-- ✅ Alert jika sudah dibayar -->
                    @if($booking->isPaid())
                        <div class="bg-green-50 border-l-4 border-green-600 rounded-lg p-4 mb-6">
                            <div class="flex items-center gap-3">
                                <div class="text-2xl">✅</div>
                                <div>
                                    <h3 class="font-bold text-green-800">Sudah Dibayar!</h3>
                                    <p class="text-sm text-green-700">Booking ini sudah berhasil dibayar pada {{ $booking->paid_at->format('d M Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- ✅ Alert jika pembayaran failed/expired -->
                    @if($booking->payment_status === 'failed')
                        <div class="bg-red-50 border-l-4 border-red-600 rounded-lg p-4 mb-6">
                            <div class="flex items-center gap-3">
                                <div class="text-2xl">❌</div>
                                <div>
                                    <h3 class="font-bold text-red-800">Pembayaran Gagal</h3>
                                    <p class="text-sm text-red-700">Silakan coba pembayaran kembali.</p>
                                </div>
                            </div>
                        </div>
                    @elseif($booking->payment_status === 'expired')
                        <div class="bg-yellow-50 border-l-4 border-yellow-600 rounded-lg p-4 mb-6">
                            <div class="flex items-center gap-3">
                                <div class="text-2xl">⏰</div>
                                <div>
                                    <h3 class="font-bold text-yellow-800">Pembayaran Expired</h3>
                                    <p class="text-sm text-yellow-700">Sesi pembayaran Anda telah berakhir. Silakan membuat pembayaran baru.</p>
                                </div>
                            </div>
                        </div>
                    @elseif($booking->payment_status === 'pending')
                        <div class="bg-blue-50 border-l-4 border-blue-600 rounded-lg p-4 mb-6">
                            <div class="flex items-center gap-3">
                                <div class="text-2xl">⏳</div>
                                <div>
                                    <h3 class="font-bold text-blue-800">Pembayaran Pending</h3>
                                    <p class="text-sm text-blue-700">Pembayaran sedang diproses. Mohon tunggu...</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Detail Booking Compact -->
                    <div class="space-y-3 mb-5">
                        <!-- Fasilitas -->
                        <div>
                            <p class="text-xs font-semibold text-blue-600 uppercase">Fasilitas</p>
                            <p class="text-sm font-bold text-gray-900">{{ $booking->facility->nama }}</p>
                        </div>

                        <!-- Tipe Penyewa & Tanggal -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-xs font-semibold text-indigo-600 uppercase">Tipe Penyewa</p>
                                <p class="text-sm font-bold text-gray-900">{{ $booking->tipe_penyewa }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-purple-600 uppercase">Kategori</p>
                                <p class="text-sm font-bold text-gray-900">{{ $booking->facility->category->nama ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <!-- Tanggal -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-xs font-semibold text-green-600 uppercase">Mulai</p>
                                <p class="text-sm font-bold text-gray-900">{{ $booking->tanggal_mulai->format('d M Y') }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-orange-600 uppercase">Selesai</p>
                                <p class="text-sm font-bold text-gray-900">{{ $booking->tanggal_selesai->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-gray-200 my-4"></div>

                    <!-- Rincian Harga Compact -->
                    <div class="space-y-2 mb-5">
                        @php
                            $mulai = \Carbon\Carbon::parse($booking->tanggal_mulai);
                            $selesai = \Carbon\Carbon::parse($booking->tanggal_selesai);
                            $hariBenar = abs($selesai->diffInDays($mulai)) + 1;
                            $totalBenar = $booking->harga_per_hari * $hariBenar;
                        @endphp

                        <div class="flex justify-between text-xs">
                            <span class="text-gray-700">Harga/Hari</span>
                            <span class="font-semibold text-gray-900">Rp {{ number_format($booking->harga_per_hari, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex justify-between text-xs pb-2 border-b border-gray-200">
                            <span class="text-gray-700">Durasi</span>
                            <span class="font-semibold text-gray-900">{{ $hariBenar }} hari</span>
                        </div>

                        <div class="flex justify-between items-center pt-2 bg-blue-50 rounded-lg px-3 py-2">
                            <span class="font-semibold text-gray-900 text-sm">Total</span>
                            <span class="text-lg font-bold text-blue-600">Rp {{ number_format($totalBenar, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Catatan (if any) -->
                    @if($booking->catatan)
                        <div class="bg-amber-50 border-l-2 border-amber-400 rounded p-2 mb-5 text-xs">
                            <p class="font-semibold text-amber-800">Catatan: {{ $booking->catatan }}</p>
                        </div>
                    @endif

                    <!-- ✅ Tombol Bayar - Hanya tampil jika bisa dibayar -->
                    @if($booking->canBePaid())
                        <button id="pay-button"
                                class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-3 rounded-lg shadow-lg transition-all text-sm">
                            💳 Bayar - Rp {{ number_format($totalBenar, 0, ',', '.') }}
                        </button>
                        <p class="text-xs text-gray-600 text-center mt-3">Powered by Midtrans</p>
                    @else
                        <!-- ✅ Tombol Disabled jika sudah dibayar -->
                        <button disabled
                                class="w-full bg-gray-400 text-white font-bold py-3 rounded-lg shadow-lg text-sm cursor-not-allowed opacity-75">
                            ✅ Sudah Dibayar
                        </button>
                        <p class="text-xs text-green-600 text-center mt-3 font-semibold">Status: {{ ucfirst(str_replace('_', ' ', $booking->payment_status)) }}</p>
                    @endif

                    <!-- Back Button -->
                    <a href="{{ route('booking.index') }}"
                       class="block w-full mt-3 text-center bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-4 rounded-lg transition text-sm">
                        ← Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Midtrans -->
    <script type="text/javascript">
        let snapToken = "{{ $snapToken ?? '' }}";
        let payButton = document.getElementById('pay-button');

        // ✅ Cek apakah button ada (hanya jika bisa dibayar)
        if (payButton) {
            payButton.onclick = function (e) {
                e.preventDefault();

                if (!snapToken || snapToken.trim() === '') {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Snap Token tidak ditemukan. Silakan refresh halaman.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                    return false;
                }

                if (typeof snap === 'undefined') {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Library Midtrans tidak berhasil dimuat. Silakan refresh halaman.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                    return false;
                }

                snap.pay(snapToken, {
                    onSuccess: function (result) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Pembayaran Anda telah berhasil.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = "{{ route('booking.index') }}";
                        });
                    },
                    onPending: function (result) {
                        Swal.fire({
                            title: 'Pending!',
                            text: 'Pembayaran masih dalam proses.',
                            icon: 'info',
                            confirmButtonText: 'OK'
                        });
                    },
                    onError: function (result) {
                        Swal.fire({
                            title: 'Gagal!',
                            text: 'Pembayaran gagal. Silakan coba lagi.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            };
        }
    </script>
</x-guest-layout>
