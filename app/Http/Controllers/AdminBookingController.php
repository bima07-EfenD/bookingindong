<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    /**
     * Tampilkan daftar semua pemesanan fasilitas
     */
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'facility.category']);

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tipe penyewa
        if ($request->filled('tipe_penyewa')) {
            $query->where('tipe_penyewa', $request->tipe_penyewa);
        }

        // Sorting
        $sort = $request->get('sort', '-created_at');
        if ($sort === '-created_at') {
            $query->latest('created_at');
        } elseif ($sort === 'created_at') {
            $query->oldest('created_at');
        } elseif ($sort === 'total_harga') {
            $query->orderBy('total_harga', 'asc');
        } elseif ($sort === '-total_harga') {
            $query->orderBy('total_harga', 'desc');
        } else {
            $query->latest('created_at');
        }

        $bookings = $query->paginate(5);

        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Tampilkan form untuk membuat pemesanan baru
     */
    public function create()
    {
        $users = \App\Models\User::all();
        $facilities = Facility::where('status', true)->with('category')->get();
        return view('admin.bookings.create', compact('users', 'facilities'));
    }

    /**
     * Simpan pemesanan baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'facility_id' => 'required|exists:facilities,id',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'tipe_penyewa' => 'required|in:EO,Komunitas,UMKM,Masyarakat Umum',
            'catatan' => 'nullable|string'
        ]);

        $facility = Facility::findOrFail($request->facility_id);

        // Cek konflik pemesanan pada rentang tanggal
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

        Booking::create([
            'user_id' => $request->user_id,
            'facility_id' => $request->facility_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'tipe_penyewa' => $request->tipe_penyewa,
            'harga_per_hari' => $facility->harga_per_hari,
            'total_harga' => $totalHarga,
            'status' => 'pending',
            'catatan' => $request->catatan
        ]);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Pemesanan fasilitas berhasil dibuat');
    }

    /**
     * Tampilkan detail pemesanan
     */
    public function show(Booking $booking)
    {
        $booking->load(['user', 'facility.category']);
        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Tampilkan form untuk edit pemesanan
     */
    public function edit(Booking $booking)
    {
        $facilities = Facility::where('status', true)->with('category')->get();
        return view('admin.bookings.edit', compact('booking', 'facilities'));
    }

    /**
     * Update pemesanan
     */
    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'facility_id' => 'required|exists:facilities,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'tipe_penyewa' => 'required|in:EO,Komunitas,UMKM,Masyarakat Umum',
            'status' => 'required|in:pending,approved,cancelled,completed',
            'approval_note' => 'nullable|string',
            'catatan' => 'nullable|string'
        ]);

        $facility = Facility::findOrFail($request->facility_id);

        // Cek konflik pemesanan pada rentang tanggal baru (kecuali booking ini sendiri)
        $existingBooking = Booking::where('facility_id', $request->facility_id)
            ->whereBetween('tanggal_mulai', [$request->tanggal_mulai, $request->tanggal_selesai])
            ->orWhere(function ($query) use ($request) {
                $query->where('facility_id', $request->facility_id)
                    ->whereBetween('tanggal_selesai', [$request->tanggal_mulai, $request->tanggal_selesai]);
            })
            ->whereIn('status', ['pending', 'approved'])
            ->where('id', '!=', $booking->id)
            ->exists();

        if ($existingBooking) {
            return back()->with('error', 'Fasilitas sudah dipesan pada rentang tanggal tersebut');
        }

        // Hitung jumlah hari dan total harga
        $tanggalMulai = \Carbon\Carbon::parse($request->tanggal_mulai);
        $tanggalSelesai = \Carbon\Carbon::parse($request->tanggal_selesai);
        $jumlahHari = $tanggalSelesai->diffInDays($tanggalMulai) + 1;
        $totalHarga = $facility->harga_per_hari * $jumlahHari;

        $booking->update([
            'facility_id' => $request->facility_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'tipe_penyewa' => $request->tipe_penyewa,
            'harga_per_hari' => $facility->harga_per_hari,
            'total_harga' => $totalHarga,
            'status' => $request->status,
            'approval_note' => $request->approval_note,
            'catatan' => $request->catatan
        ]);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Pemesanan fasilitas berhasil diperbarui');
    }

    /**
     * Hapus pemesanan
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Pemesanan fasilitas berhasil dihapus');
    }

    /**
     * Setujui pemesanan
     */
    public function approve(Booking $booking)
    {
        $booking->update(['status' => 'approved']);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Pemesanan berhasil disetujui');
    }

    /**
     * Tolak pemesanan
     */
    public function reject(Booking $booking)
    {
        $booking->update(['status' => 'cancelled']);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Pemesanan berhasil ditolak');
    }

    /**
     * Batalkan pemesanan
     */
    public function cancel(Booking $booking)
    {
        $booking->update(['status' => 'cancelled']);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Pemesanan berhasil dibatalkan');
    }

    /**
     * Perbaiki total harga semua booking
     */
    public function fixTotalHarga()
    {
        $bookings = Booking::with('facility')->get();
        $updated = 0;

        foreach ($bookings as $booking) {
            if ($booking->facility) {
                // Hitung ulang jumlah hari
                $tanggalMulai = \Carbon\Carbon::parse($booking->tanggal_mulai);
                $tanggalSelesai = \Carbon\Carbon::parse($booking->tanggal_selesai);
                $jumlahHari = $tanggalSelesai->diffInDays($tanggalMulai) + 1;

                // Hitung total harga yang benar
                $totalHargaBaru = max(0, $booking->facility->harga_per_hari * $jumlahHari);

                // Update jika berbeda atau jika negatif
                if ($booking->total_harga != $totalHargaBaru || $booking->total_harga < 0) {
                    $booking->update([
                        'harga_per_hari' => $booking->facility->harga_per_hari,
                        'total_harga' => $totalHargaBaru
                    ]);
                    $updated++;
                }
            }
        }

        return redirect()->route('admin.bookings.index')
            ->with('success', "✅ Total harga diperbaiki untuk $updated pemesanan. Semua harga negatif telah dikoreksi menjadi positif.");
    }
}
