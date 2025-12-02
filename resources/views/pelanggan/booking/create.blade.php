<x-guest-layout>
    <div class="flex">
        @include('layouts.pelanggan-sidebar')

        <div class="flex-1 p-8 bg-gray-100">
            <div class="max-w-2xl mx-auto">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-semibold">Booking Lapangan</h2>
                        <a href="{{ route('booking.index') }}"
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Kembali
                        </a>
                    </div>

                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="facility_id" class="block text-gray-700 text-sm font-bold mb-2">
                                Pilih Fasilitas
                            </label>
                            <select name="facility_id"
                                    id="facility_id"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                    required>
                                <option value="">Pilih Fasilitas</option>
                                @foreach($facilities as $facility)
                                    <option value="{{ $facility->id }}"
                                            data-harga="{{ $facility->harga_per_hari }}"
                                            {{ (old('facility_id') == $facility->id || (isset($selectedFacility) && $selectedFacility->id == $facility->id)) ? 'selected' : '' }}>
                                        {{ $facility->nama }} - Rp {{ number_format($facility->harga_per_hari, 0, ',', '.') }}/hari
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="tanggal_booking" class="block text-gray-700 text-sm font-bold mb-2">
                                Tanggal Booking
                            </label>
                            <input type="date"
                                   name="tanggal_booking"
                                   id="tanggal_booking"
                                   value="{{ old('tanggal_booking') }}"
                                   min="{{ date('Y-m-d') }}"
                                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                   required>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="jam_mulai" class="block text-gray-700 text-sm font-bold mb-2">
                                    Jam Mulai
                                </label>
                                <input type="time"
                                       name="jam_mulai"
                                       id="jam_mulai"
                                       value="{{ old('jam_mulai') }}"
                                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                       required>
                            </div>
                            <div>
                                <label for="jam_selesai" class="block text-gray-700 text-sm font-bold mb-2">
                                    Jam Selesai
                                </label>
                                <input type="time"
                                       name="jam_selesai"
                                       id="jam_selesai"
                                       value="{{ old('jam_selesai') }}"
                                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                       required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="catatan" class="block text-gray-700 text-sm font-bold mb-2">
                                Catatan (Opsional)
                            </label>
                            <textarea name="catatan"
                                      id="catatan"
                                      rows="3"
                                      class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('catatan') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <div class="bg-gray-100 p-4 rounded-lg">
                                <p class="text-gray-700 font-bold">Total Harga:</p>
                                <p id="totalHarga" class="text-2xl font-bold text-blue-600">Rp 0</p>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Buat Booking
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Panggil fungsi hitungTotalHarga saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            hitungTotalHarga();
        });

        // Fungsi untuk menghitung total harga
        function hitungTotalHarga() {
            const facilitySelect = document.getElementById('facility_id');
            const jamMulai = document.getElementById('jam_mulai').value;
            const jamSelesai = document.getElementById('jam_selesai').value;
            const totalHargaElement = document.getElementById('totalHarga');

            if (facilitySelect.value && jamMulai && jamSelesai) {
                const hargaPerHari = parseInt(facilitySelect.options[facilitySelect.selectedIndex].dataset.harga);
                const [jamMulaiHour, jamMulaiMinute] = jamMulai.split(':');
                const [jamSelesaiHour, jamSelesaiMinute] = jamSelesai.split(':');

                const mulai = new Date(2020, 0, 1, jamMulaiHour, jamMulaiMinute);
                const selesai = new Date(2020, 0, 1, jamSelesaiHour, jamSelesaiMinute);

                const diffHours = (selesai - mulai) / (1000 * 60 * 60);
                const totalHarga = hargaPerHari * diffHours;

                totalHargaElement.textContent = `Rp ${totalHarga.toLocaleString('id-ID')}`;
            } else {
                totalHargaElement.textContent = 'Rp 0';
            }
        }

        // Event listeners
        document.getElementById('facility_id').addEventListener('change', hitungTotalHarga);
        document.getElementById('jam_mulai').addEventListener('change', hitungTotalHarga);
        document.getElementById('jam_selesai').addEventListener('change', hitungTotalHarga);
    </script>
</x-guest-layout>
