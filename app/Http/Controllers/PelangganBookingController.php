<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use Illuminate\Http\Request;

class PelangganBookingController extends Controller
{
    /**
     * Tampilkan daftar pemesanan fasilitas penyewa
     */
    public function index()
    {
        $bookings = Booking::with('facility')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('pelanggan.booking.index', compact('bookings'));
    }

    /**
     * Tampilkan form untuk membuat pemesanan baru
     */
    public function create(Request $request)
    {
        $selectedFacility = null;
        if ($request->has('facility_id')) {
            $selectedFacility = Facility::findOrFail($request->facility_id);
        }

        $facilities = Facility::where('status', true)
            ->with('category')
            ->get();

        return view('pelanggan.booking.create', compact('facilities', 'selectedFacility'));
    }

    /**
     * Simpan pemesanan fasilitas baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'facility_id' => 'required|exists:facilities,id',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'tipe_penyewa' => 'required|in:EO,Komunitas,UMKM,Masyarakat Umum',
            'catatan' => 'nullable|string'
        ]);

        // Cek ketersediaan fasilitas pada rentang tanggal tersebut
        $facility = Facility::findOrFail($request->facility_id);

        $existingBooking = Booking::where('facility_id', $request->facility_id)
            ->whereBetween('tanggal_mulai', [$request->tanggal_mulai, $request->tanggal_selesai])
            ->orWhere(function ($query) use ($request) {
                $query->where('facility_id', $request->facility_id)
                    ->whereBetween('tanggal_selesai', [$request->tanggal_mulai, $request->tanggal_selesai]);
            })
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($existingBooking) {
            return back()->with('error', 'Fasilitas sudah dipesan pada rentang tanggal tersebut');
        }

        // Hitung jumlah hari dan total harga
        $tanggalMulai = \Carbon\Carbon::parse($request->tanggal_mulai);
        $tanggalSelesai = \Carbon\Carbon::parse($request->tanggal_selesai);
        $jumlahHari = $tanggalSelesai->diffInDays($tanggalMulai) + 1;
        $totalHarga = $facility->harga_per_hari * $jumlahHari;

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'facility_id' => $request->facility_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'tipe_penyewa' => $request->tipe_penyewa,
            'harga_per_hari' => $facility->harga_per_hari,
            'total_harga' => $totalHarga,
            'status' => 'pending',
            'catatan' => $request->catatan
        ]);

        return redirect()->route('booking.show', $booking->id)
            ->with('success', 'Pemesanan fasilitas berhasil dibuat dan menunggu persetujuan admin');
    }

    /**
     * Tampilkan detail pemesanan
     */
    public function show(Booking $booking)
    {
        $this->authorize('view', $booking);
        $booking->load('facility.category');
        return view('pelanggan.booking.show', compact('booking'));
    }

    /**
     * Tampilkan form untuk edit pemesanan
     */
    public function edit(Booking $booking)
    {
        $this->authorize('update', $booking);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya pemesanan dengan status pending yang dapat diubah');
        }

        $facilities = Facility::where('status', true)->with('category')->get();
        return view('pelanggan.booking.edit', compact('booking', 'facilities'));
    }

    /**
     * Update pemesanan
     */
    public function update(Request $request, Booking $booking)
    {
        $this->authorize('update', $booking);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya pemesanan dengan status pending yang dapat diubah');
        }

        $validated = $request->validate([
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'tipe_penyewa' => 'required|in:EO,Komunitas,UMKM,Masyarakat Umum',
            'catatan' => 'nullable|string'
        ]);

        // Cek ketersediaan fasilitas pada rentang tanggal baru
        $existingBooking = Booking::where('facility_id', $booking->facility_id)
            ->whereBetween('tanggal_mulai', [$request->tanggal_mulai, $request->tanggal_selesai])
            ->orWhere(function ($query) use ($request, $booking) {
                $query->where('facility_id', $booking->facility_id)
                    ->whereBetween('tanggal_selesai', [$request->tanggal_mulai, $request->tanggal_selesai]);
            })
            ->whereIn('status', ['pending', 'approved'])
            ->where('id', '!=', $booking->id)
            ->exists();

        if ($existingBooking) {
            return back()->with('error', 'Fasilitas sudah dipesan pada rentang tanggal tersebut');
        }

        // Hitung jumlah hari dengan formula yang benar menggunakan abs()
        $tanggalMulai = \Carbon\Carbon::parse($request->tanggal_mulai);
        $tanggalSelesai = \Carbon\Carbon::parse($request->tanggal_selesai);
        $jumlahHari = abs($tanggalSelesai->diffInDays($tanggalMulai)) + 1;
        $totalHarga = (int)($booking->harga_per_hari * $jumlahHari);

        $booking->update([
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'tipe_penyewa' => $request->tipe_penyewa,
            'total_harga' => $totalHarga,
            'catatan' => $request->catatan
        ]);

        return redirect()->route('booking.show', $booking->id)
            ->with('success', 'Pemesanan fasilitas berhasil diperbarui dan akan ditinjau kembali oleh admin');
    }

    /**
     * Batalkan pemesanan
     */
    public function destroy(Booking $booking)
    {
        $this->authorize('delete', $booking);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya pemesanan dengan status pending yang dapat dibatalkan');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('booking.index')
            ->with('success', 'Pemesanan fasilitas berhasil dibatalkan');
    }
}
