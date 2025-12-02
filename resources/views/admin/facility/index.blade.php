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
                            <h1 class="text-3xl font-bold text-gray-900">Manajemen Fasilitas</h1>
                            <p class="text-gray-600 mt-2">Kelola semua fasilitas publik yang tersedia</p>
                        </div>
                        <a href="{{ route('admin.facility.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            + Tambah Fasilitas
                        </a>
                    </div>

                    <!-- Alert Messages -->
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Filters -->
                    <div class="bg-white rounded-lg shadow p-4 mb-6">
                        <form action="{{ route('admin.facility.index') }}" method="GET" class="flex gap-4">
                            <input type="text" name="search" placeholder="Cari fasilitas..." value="{{ request('search') }}"
                                   class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">

                            <select name="category_id" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                                <option value="">Semua Kategori</option>
                                @foreach ($categories ?? [] as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->nama }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Cari
                            </button>
                        </form>
                    </div>

                    <!-- Table -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        @if($facilities->count())
                            <table class="w-full">
                                <thead class="bg-gray-100 border-b">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Nama Fasilitas</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Kategori</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Kapasitas</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Harga/Hari</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($facilities as $facility)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-6 py-4">
                                                <div class="font-medium text-gray-900">{{ $facility->nama }}</div>
                                                <div class="text-sm text-gray-500">{{ Str::limit($facility->deskripsi, 30) }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                                    {{ $facility->category->nama ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">{{ $facility->kapasitas }} orang</td>
                                            <td class="px-6 py-4">
                                                <span class="font-semibold text-green-600">
                                                    Rp {{ number_format($facility->harga_per_hari, 0, ',', '.') }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
                                                @if($facility->status)
                                                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                                                        Aktif
                                                    </span>
                                                @else
                                                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium">
                                                        Nonaktif
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <div class="flex justify-center gap-2">
                                                    <a href="{{ route('admin.facility.show', $facility->id) }}"
                                                       class="text-blue-600 hover:text-blue-900 font-medium">
                                                        Lihat
                                                    </a>
                                                    <a href="{{ route('admin.facility.edit', $facility->id) }}"
                                                       class="text-yellow-600 hover:text-yellow-900 font-medium">
                                                        Edit
                                                    </a>
                                                    <form action="{{ route('admin.facility.destroy', $facility->id) }}" method="POST" class="inline"
                                                          onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900 font-medium">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <!-- Pagination -->
                            <div class="bg-white px-4 py-3 border-t">
                                {{ $facilities->links() }}
                            </div>
                        @else
                            <div class="text-center py-12">
                                <p class="text-gray-500 text-lg">Tidak ada fasilitas ditemukan</p>
                                <a href="{{ route('admin.facility.create') }}" class="text-blue-600 hover:text-blue-900 font-medium mt-4 inline-block">
                                    Buat fasilitas baru →
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
