<x-guest-layout>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <div class="flex min-h-screen">
        @include('layouts.pelanggan-sidebar')

        <div class="flex-1 p-6 bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
            <div class="max-w-2xl mx-auto">
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-3xl font-bold text-gray-900">Edit Pemesanan</h1>
                    <a href="{{ route('booking.show', $booking->id) }}"
                       class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                        ← Kembali
                    </a>
                </div>

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-6">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li class="text-sm">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Main Form Card -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <form action="{{ route('booking.update', $booking->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Fasilitas (Read Only) -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                📍 Fasilitas (Tidak Bisa Diubah)
                            </label>
                            <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                                <p class="text-lg font-bold text-gray-900">{{ $booking->facility->nama }}</p>
                                <p class="text-sm text-gray-600 mt-1">{{ $booking->facility->category->nama ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-600">Harga: Rp {{ number_format($booking->harga_per_hari, 0, ',', '.') }}/hari</p>
                            </div>
                        </div>

                        <!-- Tanggal Mulai -->
                        <div class="mb-6">
                            <label for="tanggal_mulai" class="block text-sm font-semibold text-gray-700 mb-2">
                                📅 Tanggal Mulai
                            </label>
                            <input type="date"
                                   name="tanggal_mulai"
                                   id="tanggal_mulai"
                                   value="{{ old('tanggal_mulai', $booking->tanggal_mulai->format('Y-m-d')) }}"
                                   min="{{ date('Y-m-d') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   required>
                            @error('tanggal_mulai')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tanggal Selesai -->
                        <div class="mb-6">
                            <label for="tanggal_selesai" class="block text-sm font-semibold text-gray-700 mb-2">
                                📅 Tanggal Selesai
                            </label>
                            <input type="date"
                                   name="tanggal_selesai"
                                   id="tanggal_selesai"
                                   value="{{ old('tanggal_selesai', $booking->tanggal_selesai->format('Y-m-d')) }}"
                                   min="{{ date('Y-m-d') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   required>
                            @error('tanggal_selesai')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Durasi & Total (Preview) -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="bg-purple-50 rounded-lg p-4 border border-purple-200">
                                <p class="text-xs font-semibold text-purple-600 uppercase">Durasi</p>
                                <p id="durationDays" class="text-2xl font-bold text-purple-600 mt-2">0</p>
                                <p class="text-sm text-gray-600">hari</p>
                            </div>
                            <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                                <p class="text-xs font-semibold text-green-600 uppercase">Total Harga</p>
                                <p id="totalHarga" class="text-2xl font-bold text-green-600 mt-2">Rp 0</p>
                            </div>
                        </div>

                        <!-- Tipe Penyewa -->
                        <div class="mb-6">
                            <label for="tipe_penyewa" class="block text-sm font-semibold text-gray-700 mb-2">
                                👤 Tipe Penyewa
                            </label>
                            <select name="tipe_penyewa"
                                    id="tipe_penyewa"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    required>
                                <option value="">Pilih Tipe Penyewa</option>
                                <option value="EO" {{ old('tipe_penyewa', $booking->tipe_penyewa) == 'EO' ? 'selected' : '' }}>EO</option>
                                <option value="Komunitas" {{ old('tipe_penyewa', $booking->tipe_penyewa) == 'Komunitas' ? 'selected' : '' }}>Komunitas</option>
                                <option value="UMKM" {{ old('tipe_penyewa', $booking->tipe_penyewa) == 'UMKM' ? 'selected' : '' }}>UMKM</option>
                                <option value="Masyarakat Umum" {{ old('tipe_penyewa', $booking->tipe_penyewa) == 'Masyarakat Umum' ? 'selected' : '' }}>Masyarakat Umum</option>
                            </select>
                            @error('tipe_penyewa')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Catatan -->
                        <div class="mb-6">
                            <label for="catatan" class="block text-sm font-semibold text-gray-700 mb-2">
                                📝 Catatan (Opsional)
                            </label>
                            <textarea name="catatan"
                                      id="catatan"
                                      rows="3"
                                      placeholder="Tambahkan catatan jika diperlukan..."
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('catatan', $booking->catatan) }}</textarea>
                            @error('catatan')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Info Alert -->
                        <div class="bg-blue-50 border-l-4 border-blue-400 rounded p-4 mb-6">
                            <p class="text-sm text-blue-800">
                                <strong>ℹ️ Informasi:</strong> Perubahan akan ditinjau ulang oleh admin. Status akan kembali ke "Pending" setelah perubahan.
                            </p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-3">
                            <a href="{{ route('booking.show', $booking->id) }}"
                               class="flex-1 bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg transition text-center">
                                ✕ Batal
                            </a>
                            <button type="submit"
                                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
                                ✓ Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script untuk menghitung durasi dan total harga -->
    <script>
        function hitungDanUpdate() {
            const mulaiInput = document.getElementById('tanggal_mulai').value;
            const selesaiInput = document.getElementById('tanggal_selesai').value;
            const hargaPerHari = {{ $booking->harga_per_hari }};

            if (mulaiInput && selesaiInput) {
                const mulai = new Date(mulaiInput);
                const selesai = new Date(selesaiInput);
                const diffTime = selesai - mulai;
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

                if (diffDays > 0) {
                    document.getElementById('durationDays').textContent = diffDays;
                    const totalHarga = hargaPerHari * diffDays;
                    document.getElementById('totalHarga').textContent = `Rp ${totalHarga.toLocaleString('id-ID')}`;
                } else {
                    document.getElementById('durationDays').textContent = '0';
                    document.getElementById('totalHarga').textContent = 'Rp 0';
                }
            }
        }

        document.getElementById('tanggal_mulai').addEventListener('change', hitungDanUpdate);
        document.getElementById('tanggal_selesai').addEventListener('change', hitungDanUpdate);

        // Hitung saat halaman dimuat
        document.addEventListener('DOMContentLoaded', hitungDanUpdate);

        // Error message only
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: '❌ Error',
                text: '{{ session('error') }}',
                confirmButtonColor: '#dc2626'
            });
        @endif
    </script>
</x-guest-layout>
