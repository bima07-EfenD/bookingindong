@extends('layouts.app')

@section('title', 'Edit Pemesanan')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('booking.show', $booking->id) }}" class="text-blue-600 hover:text-blue-900">← Kembali</a>
        <h1 class="text-3xl font-bold text-gray-900 mt-2">Edit Pemesanan #{{ $booking->id }}</h1>
    </div>

    @if($booking->status != 'pending')
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <p>Pemesanan tidak dapat diubah karena status sudah {{ $booking->status }}</p>
        </div>
    @endif

    <!-- Form -->
    <div class="grid grid-cols-3 gap-8">
        <div class="col-span-2">
            <div class="bg-white rounded-lg shadow p-8">
                <form action="{{ route('booking.update', $booking->id) }}" method="POST" onchange="updateSummary()">
                    @csrf
                    @method('PUT')

                    <!-- Fasilitas -->
                    <div class="mb-6">
                        <label for="facility_id" class="block text-sm font-semibold text-gray-700 mb-2">Fasilitas *</label>
                        <select id="facility_id" name="facility_id" required
                                {{ $booking->status != 'pending' ? 'disabled' : '' }}
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('facility_id') border-red-500 @enderror">
                            @foreach($facilities as $fac)
                                <option value="{{ $fac->id }}"
                                        data-price="{{ $fac->harga_per_hari }}"
                                        {{ $booking->facility_id == $fac->id ? 'selected' : '' }}>
                                    {{ $fac->nama }} - Rp {{ number_format($fac->harga_per_hari, 0, ',', '.') }}/hari
                                </option>
                            @endforeach
                        </select>
                        @error('facility_id')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Tanggal Mulai -->
                    <div class="mb-6">
                        <label for="tanggal_mulai" class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Mulai Sewa *</label>
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai"
                               value="{{ old('tanggal_mulai', $booking->tanggal_mulai->format('Y-m-d')) }}" required
                               {{ $booking->status != 'pending' ? 'disabled' : '' }}
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('tanggal_mulai') border-red-500 @enderror">
                        @error('tanggal_mulai')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Tanggal Selesai -->
                    <div class="mb-6">
                        <label for="tanggal_selesai" class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Selesai Sewa *</label>
                        <input type="date" id="tanggal_selesai" name="tanggal_selesai"
                               value="{{ old('tanggal_selesai', $booking->tanggal_selesai->format('Y-m-d')) }}" required
                               {{ $booking->status != 'pending' ? 'disabled' : '' }}
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('tanggal_selesai') border-red-500 @enderror">
                        @error('tanggal_selesai')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Tipe Penyewa -->
                    <div class="mb-6">
                        <label for="tipe_penyewa" class="block text-sm font-semibold text-gray-700 mb-2">Tipe Penyewa *</label>
                        <select id="tipe_penyewa" name="tipe_penyewa" required
                                {{ $booking->status != 'pending' ? 'disabled' : '' }}
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('tipe_penyewa') border-red-500 @enderror">
                            <option value="EO" {{ old('tipe_penyewa', $booking->tipe_penyewa) == 'EO' ? 'selected' : '' }}>Event Organizer (EO)</option>
                            <option value="Komunitas" {{ old('tipe_penyewa', $booking->tipe_penyewa) == 'Komunitas' ? 'selected' : '' }}>Komunitas</option>
                            <option value="UMKM" {{ old('tipe_penyewa', $booking->tipe_penyewa) == 'UMKM' ? 'selected' : '' }}>UMKM</option>
                            <option value="Masyarakat Umum" {{ old('tipe_penyewa', $booking->tipe_penyewa) == 'Masyarakat Umum' ? 'selected' : '' }}>Masyarakat Umum</option>
                        </select>
                        @error('tipe_penyewa')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Catatan -->
                    <div class="mb-6">
                        <label for="catatan" class="block text-sm font-semibold text-gray-700 mb-2">Catatan Tambahan</label>
                        <textarea id="catatan" name="catatan" rows="4"
                                  {{ $booking->status != 'pending' ? 'disabled' : '' }}
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('catatan') border-red-500 @enderror"
                                  placeholder="Tulis catatan atau kebutuhan khusus (opsional)">{{ old('catatan', $booking->catatan) }}</textarea>
                        @error('catatan')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    @if($booking->status == 'pending')
                        <div class="flex gap-4">
                            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded">
                                Simpan Perubahan
                            </button>
                            <a href="{{ route('booking.show', $booking->id) }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-4 rounded text-center">
                                Batal
                            </a>
                        </div>
                    @else
                        <div class="flex gap-4">
                            <a href="{{ route('booking.show', $booking->id) }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-4 rounded text-center">
                                Kembali
                            </a>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <!-- Summary -->
        <div>
            <div class="bg-white rounded-lg shadow p-6 sticky top-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Ringkasan Pemesanan</h3>

                <div class="space-y-4 pb-4 border-b">
                    <div>
                        <p class="text-sm text-gray-600">Fasilitas</p>
                        <p id="summary-facility" class="font-semibold text-gray-900">{{ $booking->facility->nama }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Mulai</p>
                        <p id="summary-start-date" class="font-semibold text-gray-900">{{ $booking->tanggal_mulai->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Selesai</p>
                        <p id="summary-end-date" class="font-semibold text-gray-900">{{ $booking->tanggal_selesai->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Jumlah Hari</p>
                        <p id="summary-days" class="font-semibold text-gray-900">{{ $booking->jumlah_hari }} hari</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tipe Penyewa</p>
                        <p class="font-semibold text-gray-900">{{ $booking->tipe_penyewa }}</p>
                    </div>
                </div>

                <div class="pt-4">
                    <div class="flex justify-between mb-3">
                        <span class="text-gray-700">Harga Per Hari</span>
                        <span id="summary-price" class="font-semibold">Rp {{ number_format($booking->harga_per_hari, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-lg font-bold">
                        <span>Total</span>
                        <span id="summary-total" class="text-green-600">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded text-xs text-yellow-700">
                    <p><strong>ℹ️ Status:</strong> {{ ucfirst($booking->status) }}</p>
                    <p class="mt-1">Anda hanya dapat mengubah pemesanan saat status masih "Pending"</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const facilitySelect = document.getElementById('facility_id');
    const startDateInput = document.getElementById('tanggal_mulai');
    const endDateInput = document.getElementById('tanggal_selesai');

    facilitySelect.addEventListener('change', updateSummary);
    startDateInput.addEventListener('change', updateSummary);
    endDateInput.addEventListener('change', updateSummary);

    function updateSummary() {
        const selectedOption = facilitySelect.options[facilitySelect.selectedIndex];
        const price = parseFloat(selectedOption.dataset.price) || 0;
        const startDate = startDateInput.value;
        const endDate = endDateInput.value;

        let jumlahHari = 0;
        let totalHarga = 0;

        if (startDate && endDate) {
            const start = new Date(startDate);
            const end = new Date(endDate);
            jumlahHari = Math.floor((end - start) / (1000 * 60 * 60 * 24)) + 1;
            totalHarga = price * jumlahHari;

            document.getElementById('summary-start-date').textContent = start.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
            document.getElementById('summary-end-date').textContent = end.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
            document.getElementById('summary-days').textContent = jumlahHari + ' hari';
        }

        document.getElementById('summary-price').textContent = 'Rp ' + price.toLocaleString('id-ID', {maximumFractionDigits: 0});
        document.getElementById('summary-total').textContent = 'Rp ' + totalHarga.toLocaleString('id-ID', {maximumFractionDigits: 0});
    }
</script>

<style>
    .container {
        max-width: 1200px;
    }
</style>
@endsection
