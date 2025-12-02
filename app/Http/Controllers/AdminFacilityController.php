<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\FacilityCategory;
use Illuminate\Http\Request;

class AdminFacilityController extends Controller
{
    /**
     * Tampilkan daftar semua fasilitas publik
     */
    public function index()
    {
        $facilities = Facility::with(['category', 'bookings'])->paginate(15);
        return view('admin.facility.index', compact('facilities'));
    }

    /**
     * Tampilkan form untuk membuat fasilitas baru
     */
    public function create()
    {
        $categories = FacilityCategory::all();
        return view('admin.facility.create', compact('categories'));
    }

    /**
     * Simpan fasilitas baru ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:facility_categories,id',
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'alamat' => 'required|string',
            'kapasitas' => 'required|integer|min:1',
            'harga_per_hari' => 'required|numeric|min:0',
            'lokasi_gps' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240'
        ]);

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $nama_gambar = time() . '.' . $gambar->getClientOriginalExtension();
            $gambar->move(public_path('images/facilities'), $nama_gambar);
            $validated['gambar'] = $nama_gambar;
        }

        Facility::create($validated);

        return redirect()->route('admin.facility.index')
            ->with('success', 'Fasilitas publik berhasil ditambahkan');
    }

    /**
     * Tampilkan detail fasilitas
     */
    public function show(Facility $facility)
    {
        $facility->load(['category', 'bookings']);

        // Ambil data pemesanan terbaru
        $recentBookings = $facility->bookings()
            ->with('user')
            ->latest('created_at')
            ->limit(10)
            ->get();

        // Hitung statistik pemesanan
        $bookingsCount = $facility->bookings()->count();
        $pendingCount = $facility->bookings()->where('status', 'pending')->count();
        $approvedCount = $facility->bookings()->where('status', 'approved')->count();

        return view('admin.facility.show', compact('facility', 'recentBookings', 'bookingsCount', 'pendingCount', 'approvedCount'));
    }

    /**
     * Tampilkan form untuk edit fasilitas
     */
    public function edit(Facility $facility)
    {
        $categories = FacilityCategory::all();
        return view('admin.facility.edit', compact('facility', 'categories'));
    }

    /**
     * Update data fasilitas
     */
    public function update(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:facility_categories,id',
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'alamat' => 'required|string',
            'kapasitas' => 'required|integer|min:1',
            'harga_per_hari' => 'required|numeric|min:0',
            'lokasi_gps' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240'
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($facility->gambar && file_exists(public_path('images/facilities/' . $facility->gambar))) {
                unlink(public_path('images/facilities/' . $facility->gambar));
            }

            $gambar = $request->file('gambar');
            $nama_gambar = time() . '.' . $gambar->getClientOriginalExtension();
            $gambar->move(public_path('images/facilities'), $nama_gambar);
            $validated['gambar'] = $nama_gambar;
        }

        $facility->update($validated);

        return redirect()->route('admin.facility.index')
            ->with('success', 'Fasilitas publik berhasil diperbarui');
    }

    /**
     * Hapus fasilitas
     */
    public function destroy(Facility $facility)
    {
        if ($facility->gambar && file_exists(public_path('images/facilities/' . $facility->gambar))) {
            unlink(public_path('images/facilities/' . $facility->gambar));
        }

        $facility->delete();

        return redirect()->route('admin.facility.index')
            ->with('success', 'Fasilitas publik berhasil dihapus');
    }
}
