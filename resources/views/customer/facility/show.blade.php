@extends('layouts.app')

@section('title', $facility->nama)

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('customer.facilities.index') }}" class="text-blue-600 hover:text-blue-900">← Kembali ke Daftar</a>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-3 gap-8">
        <!-- Left: Detail Fasilitas -->
        <div class="col-span-2">
            <!-- Image -->
            @if($facility->gambar)
                <div class="bg-white rounded-lg shadow mb-6 overflow-hidden">
                    <img src="{{ asset('storage/' . $facility->gambar) }}" alt="{{ $facility->nama }}" class="w-full h-96 object-cover">
                </div>
            @endif

            <!-- Basic Info -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                            {{ $facility->category->nama ?? 'N/A' }}
                        </span>
                        <h1 class="text-4xl font-bold text-gray-900 mt-2">{{ $facility->nama }}</h1>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Harga per hari</p>
                        <p class="text-3xl font-bold text-green-600">
                            Rp {{ number_format($facility->harga_per_hari, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Details Grid -->
                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div>
                        <p class="text-sm text-gray-600">Kapasitas</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $facility->kapasitas }} <span class="text-sm text-gray-600">orang</span></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <p class="text-lg font-bold">
                            @if($facility->status)
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Tersedia</span>
                            @else
                                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm">Tidak Tersedia</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Lokasi</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $facility->alamat }}</p>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Deskripsi Fasilitas</h3>
                <p class="text-gray-700 leading-relaxed">{{ $facility->deskripsi }}</p>
            </div>

            <!-- GPS Location (jika ada) -->
            @if($facility->lokasi_gps)
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Lokasi GPS</h3>
                    <p class="text-gray-700">{{ $facility->lokasi_gps }}</p>
                    <p class="text-sm text-gray-600 mt-2">Koordinat: {{ $facility->lokasi_gps }}</p>
                </div>
            @endif
        </div>

        <!-- Right: Booking Card -->
        <div>
            <div class="bg-white rounded-lg shadow p-6 sticky top-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Pesan Fasilitas Ini</h3>

                @auth
                    @if($facility->status)
                        <form action="{{ route('booking.store') }}" method="POST" id="bookingForm">
                            @csrf
                            <input type="hidden" name="facility_id" value="{{ $facility->id }}">

                            <!-- Tanggal Mulai -->
                            <div class="mb-4">
                                <label for="tanggal_mulai" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Tanggal Mulai *
                                </label>
                                <input type="date"
                                       name="tanggal_mulai"
                                       id="tanggal_mulai"
                                       required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                                @error('tanggal_mulai')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Tanggal Selesai -->
                            <div class="mb-4">
                                <label for="tanggal_selesai" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Tanggal Selesai *
                                </label>
                                <input type="date"
                                       name="tanggal_selesai"
                                       id="tanggal_selesai"
                                       required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                                @error('tanggal_selesai')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Tipe Penyewa -->
                            <div class="mb-4">
                                <label for="tipe_penyewa" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Tipe Penyewa *
                                </label>
                                <select name="tipe_penyewa"
                                        id="tipe_penyewa"
                                        required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                                    <option value="">-- Pilih Tipe Penyewa --</option>
                                    <option value="EO">EO (Event Organizer)</option>
                                    <option value="Komunitas">Komunitas</option>
                                    <option value="UMKM">UMKM</option>
                                    <option value="Masyarakat Umum" selected>Masyarakat Umum</option>
                                </select>
                                @error('tipe_penyewa')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Informasi Perhitungan -->
                            <div class="bg-blue-50 border border-blue-200 rounded p-4 mb-4">
                                <div class="grid grid-cols-2 gap-2 mb-3">
                                    <div>
                                        <p class="text-xs text-gray-600">Jumlah Hari</p>
                                        <p class="text-2xl font-bold text-blue-600" id="jumlahHari">0</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-600">Harga/Hari</p>
                                        <p class="text-lg font-bold text-gray-900">
                                            Rp {{ number_format($facility->harga_per_hari, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                                <hr class="my-2">
                                <div>
                                    <p class="text-xs text-gray-600">Total Harga</p>
                                    <p class="text-3xl font-bold text-green-600" id="totalHarga">Rp 0</p>
                                    <p class="text-xs text-gray-500 mt-1">Belum termasuk pajak dan biaya administrasi</p>
                                </div>
                            </div>

                            <!-- Catatan -->
                            <div class="mb-4">
                                <label for="catatan" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Catatan (Opsional)
                                </label>
                                <textarea name="catatan"
                                          id="catatan"
                                          rows="2"
                                          placeholder="Tambahkan catatan khusus jika ada..."
                                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"></textarea>
                            </div>

                            <!-- Error Messages -->
                            @if ($errors->any())
                                <div class="bg-red-50 border border-red-200 rounded p-3 mb-4">
                                    <ul class="list-disc list-inside text-sm text-red-600">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!-- Button -->
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded transition">
                                Pesan Sekarang
                            </button>
                        </form>
                    @else
                        <div class="bg-red-50 border border-red-200 rounded p-4 text-center">
                            <p class="text-red-800 font-medium">Fasilitas sedang tidak tersedia</p>
                            <p class="text-sm text-red-600 mt-1">Silakan hubungi admin untuk informasi lebih lanjut</p>
                        </div>
                    @endif
                @else
                    <div class="bg-yellow-50 border border-yellow-200 rounded p-4 text-center">
                        <p class="text-yellow-800 font-medium mb-3">Anda perlu login terlebih dahulu</p>
                        <a href="{{ route('login') }}" class="block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-2">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="block bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Daftar Akun
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>

<script>
    const hargaPerHari = {{ $facility->harga_per_hari }};
    const facilityId = {{ $facility->id }};

    // Get today's date in YYYY-MM-DD format
    function getTodayDate() {
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        return today.toISOString().split('T')[0];
    }

    const today = getTodayDate();

    // Set minimum date to today
    document.getElementById('tanggal_mulai').min = today;
    document.getElementById('tanggal_selesai').min = today;

    // Set default value to today
    document.getElementById('tanggal_mulai').value = today;

    // Event listeners untuk perhitungan real-time
    document.getElementById('tanggal_mulai').addEventListener('change', function() {
        const tanggalMulai = this.value;

        // Validasi: tanggal mulai tidak boleh sebelum hari ini
        if (tanggalMulai < today) {
            this.value = today;
            alert('Tanggal mulai tidak boleh sebelum hari ini!');
            return;
        }

        if (tanggalMulai) {
            // Tampilkan pop-up konfirmasi tanggal mulai
            tampilkanPopUpTanggalMulai(tanggalMulai);

            // Set minimum tanggal selesai sama dengan tanggal mulai
            document.getElementById('tanggal_selesai').min = tanggalMulai;
            document.getElementById('tanggal_selesai').value = '';
            hitungTotal();
        }
    });

    document.getElementById('tanggal_selesai').addEventListener('change', function() {
        const tanggalMulai = document.getElementById('tanggal_mulai').value;
        const tanggalSelesai = this.value;

        // Validasi: tanggal selesai tidak boleh sebelum tanggal mulai
        if (tanggalSelesai < tanggalMulai) {
            this.value = '';
            alert('Tanggal selesai tidak boleh sebelum tanggal mulai!');
            return;
        }

        // Cek ketersediaan ketika tanggal selesai berubah
        if (tanggalMulai && tanggalSelesai) {
            cekKetersediaanTanggal(tanggalMulai, tanggalSelesai);
        }

        hitungTotal();
    });

    // Fungsi untuk cek ketersediaan tanggal ke server
    function cekKetersediaanTanggal(tanggalMulai, tanggalSelesai) {
        // Menampilkan loading
        showLoading(true);

        fetch('{{ route("facilities.checkDateRangeAvailability") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                facility_id: facilityId,
                tanggal_mulai: tanggalMulai,
                tanggal_selesai: tanggalSelesai
            })
        })
        .then(response => response.json())
        .then(data => {
            showLoading(false);

            if (!data.available) {
                // Ada bentrok, tampilkan pop-up error
                tampilkanPopUpError(tanggalMulai, tanggalSelesai, data.conflictDates);

                // Reset input
                document.getElementById('tanggal_selesai').value = '';
                hitungTotal();
            } else {
                // Tersedia, tampilkan pop-up success
                tampilkanPopUpSuccess(tanggalMulai, tanggalSelesai);
            }
        })
        .catch(error => {
            showLoading(false);
            console.error('Error:', error);
        });
    }

    // Pop-up ketika ada bentrok
    function tampilkanPopUpError(tanggalMulai, tanggalSelesai, conflictDates) {
        let conflictInfo = '<strong>Fasilitas tidak tersedia karena ada pemesanan yang bentrok:</strong><br><br>';

        conflictDates.forEach((booking, index) => {
            conflictInfo += `<div style="background-color: #fee; padding: 10px; margin: 5px 0; border-radius: 5px; border-left: 4px solid #c33;">
                <strong>Pemesanan ${index + 1}:</strong><br>
                Dari: ${formatTanggal(booking.tanggal_mulai)}<br>
                Sampai: ${formatTanggal(booking.tanggal_selesai)}<br>
                Status: <span style="color: ${booking.status === 'approved' ? '#28a745' : '#ffc107'}; font-weight: bold;">${booking.status}</span>
            </div>`;
        });

        conflictInfo += '<br><strong>Silakan pilih tanggal lain yang tidak bentrok.</strong>';

        Swal.fire({
            icon: 'error',
            title: '❌ Fasilitas Tidak Tersedia',
            html: conflictInfo,
            confirmButtonText: 'OK',
            confirmButtonColor: '#c33'
        });
    }

    // Pop-up ketika memilih tanggal mulai
    function tampilkanPopUpTanggalMulai(tanggalMulai) {
        Swal.fire({
            icon: 'info',
            title: '📅 Tanggal Mulai Dipilih',
            html: `
                <div style="text-align: left; background-color: #e3f2fd; padding: 15px; border-radius: 8px;">
                    <p><strong>Tanggal Mulai:</strong></p>
                    <p style="font-size: 18px; color: #1976d2; font-weight: bold;">${formatTanggal(tanggalMulai)}</p>
                    <hr style="margin: 15px 0;">
                    <p style="color: #555; font-size: 14px;">Silakan pilih <strong>Tanggal Selesai</strong> untuk melanjutkan pemesanan</p>
                </div>
            `,
            confirmButtonText: 'Lanjutkan',
            confirmButtonColor: '#1976d2'
        });
    }

    // Pop-up ketika berhasil (tersedia)
    function tampilkanPopUpSuccess(tanggalMulai, tanggalSelesai) {
        // Hitung jumlah hari
        const mulai = new Date(tanggalMulai + 'T00:00:00');
        const selesai = new Date(tanggalSelesai + 'T00:00:00');
        const diffMs = selesai - mulai;
        const jumlahHari = Math.floor(diffMs / (1000 * 60 * 60 * 24)) + 1;
        const totalHarga = hargaPerHari * jumlahHari;

        Swal.fire({
            icon: 'success',
            title: '✅ Fasilitas Tersedia!',
            html: `
                <div style="text-align: left; background-color: #f0f8ff; padding: 15px; border-radius: 8px;">
                    <p><strong>Tanggal Mulai:</strong> ${formatTanggal(tanggalMulai)}</p>
                    <p><strong>Tanggal Selesai:</strong> ${formatTanggal(tanggalSelesai)}</p>
                    <hr>
                    <p><strong>Jumlah Hari:</strong> ${jumlahHari} hari</p>
                    <p><strong>Harga per Hari:</strong> Rp ${new Intl.NumberFormat('id-ID').format(hargaPerHari)}</p>
                    <p style="font-size: 18px; color: #28a745;"><strong>Total: Rp ${new Intl.NumberFormat('id-ID').format(totalHarga)}</strong></p>
                </div>
            `,
            confirmButtonText: 'Lanjutkan',
            confirmButtonColor: '#28a745'
        });
    }

    // Format tanggal ke format readable
    function formatTanggal(dateStr) {
        const date = new Date(dateStr + 'T00:00:00');
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        return date.toLocaleDateString('id-ID', options);
    }

    // Loading indicator
    function showLoading(show) {
        // Bisa ditambahkan loading spinner jika diperlukan
        console.log(show ? 'Loading...' : 'Loading complete');
    }

    function hitungTotal() {
        const tanggalMulai = document.getElementById('tanggal_mulai').value;
        const tanggalSelesai = document.getElementById('tanggal_selesai').value;
        const jumlahHariElement = document.getElementById('jumlahHari');
        const totalHargaElement = document.getElementById('totalHarga');

        if (tanggalMulai && tanggalSelesai) {
            // Parse dates
            const mulai = new Date(tanggalMulai + 'T00:00:00');
            const selesai = new Date(tanggalSelesai + 'T00:00:00');

            // Hitung perbedaan hari
            const diffMs = selesai - mulai;
            const diffDays = diffMs / (1000 * 60 * 60 * 24);

            // Jumlah hari = selisih hari + 1
            const jumlahHari = Math.floor(diffDays) + 1;

            if (jumlahHari > 0) {
                const totalHarga = hargaPerHari * jumlahHari;

                jumlahHariElement.textContent = jumlahHari + ' hari';
                totalHargaElement.textContent = 'Rp ' + totalHarga.toLocaleString('id-ID');
            } else {
                jumlahHariElement.textContent = '0';
                totalHargaElement.textContent = 'Rp 0';
            }
        } else {
            jumlahHariElement.textContent = '0';
            totalHargaElement.textContent = 'Rp 0';
        }
    }

    // Panggil fungsi saat halaman dimuat untuk inisialisasi
    document.addEventListener('DOMContentLoaded', hitungTotal);
</script>

<!-- Tambahkan SweetAlert2 untuk pop-up yang lebih cantik -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .container {
        max-width: 1200px;
    }
</style>
@endsection
