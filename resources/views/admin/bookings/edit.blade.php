<x-guest-layout>
    <div class="flex">
        @include('layouts.admin-sidebar')

        <div class="flex-1 p-8 bg-gray-100">
            <div class="max-w-2xl mx-auto">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-semibold">Edit Booking</h2>
                        <a href="{{ route('admin.bookings.index') }}"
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

                    <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST">
                        @csrf
                        @method('PUT')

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
                                            {{ old('facility_id', $booking->facility_id) == $facility->id ? 'selected' : '' }}>
                                        {{ $facility->nama }} - Rp {{ number_format($facility->harga_per_hari, 0, ',', '.') }}/hari
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="tanggal_mulai" class="block text-gray-700 text-sm font-bold mb-2">
                                Tanggal Mulai Sewa
                            </label>
                            <input type="date"
                                   name="tanggal_mulai"
                                   id="tanggal_mulai"
                                   value="{{ old('tanggal_mulai', $booking->tanggal_mulai->format('Y-m-d')) }}"
                                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label for="tanggal_selesai" class="block text-gray-700 text-sm font-bold mb-2">
                                Tanggal Selesai Sewa
                            </label>
                            <input type="date"
                                   name="tanggal_selesai"
                                   id="tanggal_selesai"
                                   value="{{ old('tanggal_selesai', $booking->tanggal_selesai->format('Y-m-d')) }}"
                                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label for="tipe_penyewa" class="block text-gray-700 text-sm font-bold mb-2">
                                Tipe Penyewa
                            </label>
                            <select name="tipe_penyewa"
                                    id="tipe_penyewa"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                    required>
                                <option value="EO" {{ old('tipe_penyewa', $booking->tipe_penyewa) == 'EO' ? 'selected' : '' }}>EO</option>
                                <option value="Komunitas" {{ old('tipe_penyewa', $booking->tipe_penyewa) == 'Komunitas' ? 'selected' : '' }}>Komunitas</option>
                                <option value="UMKM" {{ old('tipe_penyewa', $booking->tipe_penyewa) == 'UMKM' ? 'selected' : '' }}>UMKM</option>
                                <option value="Masyarakat Umum" {{ old('tipe_penyewa', $booking->tipe_penyewa) == 'Masyarakat Umum' ? 'selected' : '' }}>Masyarakat Umum</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="status" class="block text-gray-700 text-sm font-bold mb-2">
                                Status
                            </label>
                            <select name="status"
                                    id="status"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                    required>
                                <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ old('status', $booking->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="cancelled" {{ old('status', $booking->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="completed" {{ old('status', $booking->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="catatan" class="block text-gray-700 text-sm font-bold mb-2">
                                Catatan
                            </label>
                            <textarea name="catatan"
                                      id="catatan"
                                      rows="3"
                                      class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('catatan', $booking->catatan) }}</textarea>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Simpan Booking
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
