<x-guest-layout>
    <div class="min-h-screen pl-64 bg-gray-100">
        <div class="flex">
            <!-- Sidebar -->
            @include('layouts.admin-sidebar')

            <!-- Main Content -->
            <div class="flex-1">
                <div class="p-8">
                    <!-- Header -->
                    <div class="flex justify-between items-center mb-8">
                        <div>
                            <a href="{{ route('admin.facility.index') }}" class="text-blue-600 hover:text-blue-900">← Kembali</a>
                            <h1 class="text-3xl font-bold text-gray-900 mt-2">{{ $facility->nama }}</h1>
                            <p class="text-gray-600 mt-1">{{ $facility->category->nama ?? 'N/A' }}</p>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.facility.edit', $facility->id) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                                Edit
                            </a>
                            <form action="{{ route('admin.facility.destroy', $facility->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Detail Section -->
                    <div class="grid grid-cols-3 gap-6 mb-8">
                        <!-- Left: Main Info -->
                        <div class="col-span-2">
                            <!-- Image -->
                            @if($facility->gambar)
                                <div class="bg-white rounded-lg shadow mb-6 overflow-hidden">
                                    <img src="{{ asset('storage/' . $facility->gambar) }}" alt="{{ $facility->nama }}" class="w-full h-96 object-cover">
                                </div>
                            @endif

                            <!-- Information -->
                            <div class="bg-white rounded-lg shadow p-6 mb-6">
                                <h3 class="text-xl font-bold text-gray-900 mb-4">Informasi Fasilitas</h3>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-gray-600">Kategori</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $facility->category->nama ?? 'N/A' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Kapasitas</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $facility->kapasitas }} orang</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Harga Per Hari</p>
                                        <p class="text-lg font-semibold text-green-600">Rp {{ number_format($facility->harga_per_hari, 0, ',', '.') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Status</p>
                                        <p class="text-lg font-semibold">
                                            @if($facility->status)
                                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Aktif</span>
                                            @else
                                                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm">Nonaktif</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <div>
                                    <p class="text-sm text-gray-600 mb-2">Alamat</p>
                                    <p class="text-gray-900">{{ $facility->alamat }}</p>
                                </div>

                                @if($facility->lokasi_gps)
                                    <hr class="my-4">
                                    <div>
                                        <p class="text-sm text-gray-600 mb-2">Lokasi GPS</p>
                                        <p class="text-gray-900">{{ $facility->lokasi_gps }}</p>
                                    </div>
                                @endif

                                <hr class="my-4">

                                <div>
                                    <p class="text-sm text-gray-600 mb-2">Deskripsi</p>
                                    <p class="text-gray-900 leading-relaxed">{{ $facility->deskripsi }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Stats -->
                        <div>
                            <div class="bg-white rounded-lg shadow p-6">
                                <h3 class="text-xl font-bold text-gray-900 mb-4">Statistik</h3>

                                <div class="mb-6">
                                    <p class="text-sm text-gray-600">Total Pemesanan</p>
                                    <p class="text-3xl font-bold text-blue-600">{{ $bookingsCount ?? 0 }}</p>
                                </div>

                                <div class="mb-6">
                                    <p class="text-sm text-gray-600">Pemesanan Pending</p>
                                    <p class="text-3xl font-bold text-yellow-600">{{ $pendingCount ?? 0 }}</p>
                                </div>

                                <div class="mb-6">
                                    <p class="text-sm text-gray-600">Pemesanan Disetujui</p>
                                    <p class="text-3xl font-bold text-green-600">{{ $approvedCount ?? 0 }}</p>
                                </div>

                                <div>
                                    <p class="text-sm text-gray-600">Rating</p>
                                    <p class="text-3xl font-bold text-purple-600">{{ $facility->rating ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Bookings -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="p-6 border-b">
                            <h3 class="text-xl font-bold text-gray-900">Pemesanan Terbaru</h3>
                        </div>

                        @if($recentBookings->count())
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-100 border-b">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Penyewa</th>
                                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Tanggal Mulai</th>
                                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Tanggal Selesai</th>
                                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Tipe Penyewa</th>
                                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Total</th>
                                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                                            <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentBookings as $booking)
                                            <tr class="border-b hover:bg-gray-50">
                                                <td class="px-6 py-4">{{ $booking->user->name ?? 'N/A' }}</td>
                                                <td class="px-6 py-4">{{ $booking->tanggal_mulai->format('d M Y') }}</td>
                                                <td class="px-6 py-4">{{ $booking->tanggal_selesai->format('d M Y') }}</td>
                                                <td class="px-6 py-4">{{ $booking->tipe_penyewa }}</td>
                                                <td class="px-6 py-4 font-semibold">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                                                <td class="px-6 py-4">
                                                    @component('components.booking-status-badge', ['status' => $booking->status])
                                                    @endcomponent
                                                </td>
                                                <td class="px-6 py-4 text-center">
                                                    <a href="{{ route('admin.bookings.show', $booking->id) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                                        Lihat
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="p-6 text-center text-gray-500">
                                Belum ada pemesanan
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
