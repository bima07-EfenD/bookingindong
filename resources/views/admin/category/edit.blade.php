@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('admin.categories.index') }}" class="text-blue-600 hover:text-blue-900">← Kembali</a>
        <h1 class="text-3xl font-bold text-gray-900 mt-2">Edit Kategori: {{ $category->nama }}</h1>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-lg shadow p-8 max-w-2xl">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Nama Kategori -->
            <div class="mb-6">
                <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama Kategori *</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $category->nama) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('nama') border-red-500 @enderror">
                @error('nama')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div class="mb-6">
                <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi *</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" required
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi', $category->deskripsi) }}</textarea>
                @error('deskripsi')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Icon -->
            <div class="mb-6">
                <label for="icon" class="block text-sm font-semibold text-gray-700 mb-2">Icon (Emoji atau Simbol) *</label>
                <input type="text" id="icon" name="icon" value="{{ old('icon', $category->icon) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('icon') border-red-500 @enderror">
                <p class="text-gray-500 text-sm mt-1">
                    Preview: <span class="text-2xl">{{ $category->icon }}</span>
                </p>
                @error('icon')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Info Fasilitas -->
            <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                <p class="text-sm text-gray-700">
                    <strong>Jumlah Fasilitas:</strong> {{ $category->facilities_count ?? 0 }} fasilitas menggunakan kategori ini
                </p>
            </div>

            <!-- Buttons -->
            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Update Kategori
                </button>
                <a href="{{ route('admin.categories.index') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<style>
    .container {
        max-width: 800px;
    }
</style>
@endsection
