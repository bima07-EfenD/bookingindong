@extends('layouts.app')

@section('title', 'Form Pemesanan Fasilitas')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('customer.facilities.index') }}" class="text-blue-600 hover:text-blue-900">← Kembali</a>
        <h1 class="text-3xl font-bold text-gray-900 mt-2">Form Pemesanan Fasilitas</h1>
    </div>

    <!-- Form Card -->
    <div class="grid grid-cols-3 gap-8">
        <!-- Form -->
        <div class="col-span-2">
            <div class="bg-white rounded-lg shadow p-8">
                <form action="{{ route('booking.store') }}" method="POST">
                    @csrf

                    <!-- Fasilitas -->
                    <div class="mb-6">
                        <label for="facility_id" class="block text-sm font-semibold text-gray-700 mb-2">Pilih Fasilitas *</label>
                        <select id="facility_id" name="facility_id" required onchange="updateFacilityInfo()"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('facility_id') border-red-500 @enderror">
                            <option value="">-- Pilih Fasilitas --</option>
                            @foreach($facilities as $fac)
                                <option value="{{ $fac->id }}"
                                        data-price="{{ $fac->harga_per_hari }}"
                                        data-name="{{ $fac->nama }}"
                                        data-category="{{ $fac->category->nama }}"
                                        {{ old('facility_id') == $fac->id ? 'selected' : '' }}>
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
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('tanggal_mulai') border-red-500 @enderror">
                        @error('tanggal_mulai')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Tanggal Selesai -->
                    <div class="mb-6">
                        <label for="tanggal_selesai" class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Selesai Sewa *</label>
                        <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('tanggal_selesai') border-red-500 @enderror">
                        @error('tanggal_selesai')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Tipe Penyewa -->
                    <div class="mb-6">
                        <label for="tipe_penyewa" class="block text-sm font-semibold text-gray-700 mb-2">Tipe Penyewa *</label>
                        <select id="tipe_penyewa" name="tipe_penyewa" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('tipe_penyewa') border-red-500 @enderror">
                            <option value="">-- Pilih Tipe Penyewa --</option>
                            <option value="EO" {{ old('tipe_penyewa') == 'EO' ? 'selected' : '' }}>Event Organizer (EO)</option>
                            <option value="Komunitas" {{ old('tipe_penyewa') == 'Komunitas' ? 'selected' : '' }}>Komunitas</option>
                            <option value="UMKM" {{ old('tipe_penyewa') == 'UMKM' ? 'selected' : '' }}>UMKM</option>
                            <option value="Masyarakat Umum" {{ old('tipe_penyewa') == 'Masyarakat Umum' ? 'selected' : '' }}>Masyarakat Umum</option>
                        </select>
                        @error('tipe_penyewa')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Catatan -->
                    <div class="mb-6">
                        <label for="catatan" class="block text-sm font-semibold text-gray-700 mb-2">Catatan Tambahan</label>
                        <textarea id="catatan" name="catatan" rows="4"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('catatan') border-red-500 @enderror"
                                  placeholder="Tulis catatan atau kebutuhan khusus (opsional)">{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded">
                            Lanjut ke Pembayaran
                        </button>
                        <a href="{{ route('customer.facilities.index') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-4 rounded text-center">
                            Batal
                        </a>
                    </div>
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
                        <p id="summary-facility" class="font-semibold text-gray-900">Belum dipilih</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Kategori</p>
                        <p id="summary-category" class="font-semibold text-gray-900">-</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Mulai</p>
                        <p id="summary-start-date" class="font-semibold text-gray-900">Belum dipilih</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Selesai</p>
                        <p id="summary-end-date" class="font-semibold text-gray-900">Belum dipilih</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Jumlah Hari</p>
                        <p id="summary-days" class="font-semibold text-gray-900">-</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tipe Penyewa</p>
                        <p id="summary-type" class="font-semibold text-gray-900">-</p>
                    </div>
                </div>

                <div class="pt-4">
                    <div class="flex justify-between mb-3">
                        <span class="text-gray-700">Harga Per Hari</span>
                        <span id="summary-price" class="font-semibold">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-lg font-bold">
                        <span>Total</span>
                        <span id="summary-total" class="text-green-600">Rp 0</span>
                    </div>
                </div>

                <div class="mt-4 p-3 bg-blue-50 rounded text-xs text-gray-600">
                    <p>💡 Harga ditampilkan per hari. Total harga dihitung berdasarkan jumlah hari sewa yang dipilih.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const facilitySelect = document.getElementById('facility_id');
    const startDateInput = document.getElementById('tanggal_mulai');
    const endDateInput = document.getElementById('tanggal_selesai');
    const typeSelect = document.getElementById('tipe_penyewa');

    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    startDateInput.min = today;
    endDateInput.min = today;

    // Update summary on change
    facilitySelect.addEventListener('change', updateSummary);
    startDateInput.addEventListener('change', updateSummary);
    endDateInput.addEventListener('change', updateSummary);
    typeSelect.addEventListener('change', updateSummary);

    function updateFacilityInfo() {
        updateSummary();
    }

    function updateSummary() {
        const selectedFacility = facilitySelect.options[facilitySelect.selectedIndex];
        const price = parseFloat(selectedFacility.dataset.price) || 0;
        const name = selectedFacility.dataset.name || 'Belum dipilih';
        const category = selectedFacility.dataset.category || '-';
        const startDate = startDateInput.value || null;
        const endDate = endDateInput.value || null;
        const type = typeSelect.value || '-';

        // Update basic info
        document.getElementById('summary-facility').textContent = name;
        document.getElementById('summary-category').textContent = category;
        document.getElementById('summary-type').textContent = type;

        // Format dates
        if (startDate) {
            document.getElementById('summary-start-date').textContent = new Date(startDate).toLocaleDateString('id-ID');
            endDateInput.min = startDate;
        } else {
            document.getElementById('summary-start-date').textContent = 'Belum dipilih';
        }

        if (endDate) {
            document.getElementById('summary-end-date').textContent = new Date(endDate).toLocaleDateString('id-ID');
        } else {
            document.getElementById('summary-end-date').textContent = 'Belum dipilih';
        }

        // Calculate days and total price
        let jumlahHari = 0;
        let totalHarga = 0;

        if (startDate && endDate) {
            const start = new Date(startDate);
            const end = new Date(endDate);
            jumlahHari = Math.floor((end - start) / (1000 * 60 * 60 * 24)) + 1;
            totalHarga = price * jumlahHari;
        }

        document.getElementById('summary-days').textContent = jumlahHari > 0 ? jumlahHari + ' hari' : '-';
        document.getElementById('summary-price').textContent = 'Rp ' + price.toLocaleString('id-ID', {maximumFractionDigits: 0});
        document.getElementById('summary-total').textContent = 'Rp ' + totalHarga.toLocaleString('id-ID', {maximumFractionDigits: 0});
    }

    // Initialize on page load
    updateSummary();
</script>

<style>
    .container {
        max-width: 1200px;
    }
</style>
@endsection
