<?php

namespace App\Http\Controllers;

use App\Models\FacilityCategory;
use Illuminate\Http\Request;

class AdminFacilityCategoryController extends Controller
{
    /**
     * Tampilkan daftar kategori fasilitas publik
     */
    public function index()
    {
        $categories = FacilityCategory::withCount('facilities')->paginate(15);
        return view('admin.category.index', compact('categories'));
    }

    /**
     * Tampilkan form untuk membuat kategori baru
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Simpan kategori baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|unique:facility_categories|max:255',
            'deskripsi' => 'nullable|string',
            'icon' => 'nullable|string'
        ]);

        FacilityCategory::create($validated);

        return redirect()->route('admin.category.index')
            ->with('success', 'Kategori fasilitas berhasil ditambahkan');
    }

    /**
     * Tampilkan form untuk edit kategori
     */
    public function edit(FacilityCategory $category)
    {
        return view('admin.category.edit', compact('category'));
    }

    /**
     * Update kategori
     */
    public function update(Request $request, FacilityCategory $category)
    {
        $validated = $request->validate([
            'nama' => 'required|string|unique:facility_categories,nama,' . $category->id . '|max:255',
            'deskripsi' => 'nullable|string',
            'icon' => 'nullable|string'
        ]);

        $category->update($validated);

        return redirect()->route('admin.category.index')
            ->with('success', 'Kategori fasilitas berhasil diperbarui');
    }

    /**
     * Hapus kategori
     */
    public function destroy(FacilityCategory $category)
    {
        if ($category->facilities()->count() > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki fasilitas');
        }

        $category->delete();

        return redirect()->route('admin.category.index')
            ->with('success', 'Kategori fasilitas berhasil dihapus');
    }
}
