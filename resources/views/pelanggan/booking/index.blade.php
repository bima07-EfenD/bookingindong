@extends('layouts.customer')

@section('title', 'Riwayat Booking')

@section('content')
    <div class="container px-4 py-8 mx-auto">
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-semibold">Riwayat Booking</h2>
                    <a href="{{ route('booking.create') }}"
                        class="px-4 py-2 font-bold text-white bg-red-500 rounded hover:bg-red-700">
                        Booking Baru
                    </a>
                </div>

                @if (session('success'))
                    <div class="relative px-4 py-3 mb-4 text-green-700 bg-green-100 border border-green-400 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Fasilitas</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Tanggal Mulai - Selesai</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Jumlah Hari</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Status</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Total</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($bookings as $booking)
                                @php
                                    // Hitung ulang jumlah hari dan total harga untuk menampilkan nilai yang benar
                                    $mulai =
                                        $booking->tanggal_mulai instanceof \Carbon\Carbon
                                            ? $booking->tanggal_mulai
                                            : \Carbon\Carbon::parse($booking->tanggal_mulai);
                                    $selesai =
                                        $booking->tanggal_selesai instanceof \Carbon\Carbon
                                            ? $booking->tanggal_selesai
                                            : \Carbon\Carbon::parse($booking->tanggal_selesai);

                                    $diff = abs($selesai->diffInDays($mulai));
                                    $jumlahHariList = $diff + 1;
                                    $totalHargaList = (float) $booking->harga_per_hari * $jumlahHariList;
                                @endphp
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $booking->facility->nama }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $booking->tanggal_mulai->format('d/m/Y') }} -
                                        {{ $booking->tanggal_selesai->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $jumlahHariList }} hari</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                    {{ $booking->status === 'approved'
                                                        ? 'bg-green-100 text-green-800'
                                                        : ($booking->status === 'cancelled'
                                                            ? 'bg-red-100 text-red-800'
                                                            : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        Rp {{ number_format($totalHargaList, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('booking.show', $booking->id) }}"
                                            class="px-4 py-2 font-bold text-white bg-red-500 rounded hover:bg-red-700">
                                            Lihat
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-6 py-4 text-center whitespace-nowrap" colspan="6">
                                        Tidak ada booking
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
