<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Pemesanan - Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(4px);
            z-index: 50;
            animation: fadeIn 0.3s ease-out;
        }

        .modal-overlay.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 450px;
            width: 90%;
            animation: slideIn 0.3s ease-out;
            overflow: hidden;
        }

        .modal-header {
            padding: 24px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .modal-icon {
            font-size: 28px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-icon.success {
            background-color: #dcfce7;
            color: #15803d;
        }

        .modal-icon.danger {
            background-color: #fee2e2;
            color: #dc2626;
        }

        .modal-icon.warning {
            background-color: #fef3c7;
            color: #d97706;
        }

        .modal-title {
            font-size: 20px;
            font-weight: 600;
            color: #1f2937;
            margin: 0;
        }

        .modal-body {
            padding: 24px;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
        }

        .modal-footer {
            padding: 16px 24px;
            background-color: #f9fafb;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            border-top: 1px solid #e5e7eb;
        }

        .modal-btn {
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }

        .modal-btn-secondary {
            background-color: #e5e7eb;
            color: #374151;
        }

        .modal-btn-secondary:hover {
            background-color: #d1d5db;
        }

        .modal-btn-primary {
            background-color: #3b82f6;
            color: white;
        }

        .modal-btn-primary:hover {
            background-color: #2563eb;
        }

        .modal-btn-success {
            background-color: #10b981;
            color: white;
        }

        .modal-btn-success:hover {
            background-color: #059669;
        }

        .modal-btn-danger {
            background-color: #ef4444;
            color: white;
        }

        .modal-btn-danger:hover {
            background-color: #dc2626;
        }

        .modal-btn-warning {
            background-color: #f59e0b;
            color: white;
        }

        .modal-btn-warning:hover {
            background-color: #d97706;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Export Modal Styles */
        .export-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(4px);
            z-index: 50;
            animation: fadeIn 0.3s ease-out;
        }

        .export-modal-overlay.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .export-modal-content {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 400px;
            width: 90%;
            animation: slideIn 0.3s ease-out;
            overflow: hidden;
        }

        .export-modal-header {
            padding: 24px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .export-modal-icon {
            font-size: 28px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background-color: #fef3c7;
            color: #d97706;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .export-modal-title {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
            margin: 0;
        }

        .export-modal-body {
            padding: 24px;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
        }

        .export-modal-footer {
            padding: 16px 24px;
            background-color: #f9fafb;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            border-top: 1px solid #e5e7eb;
        }

        .export-modal-btn {
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }

        .export-modal-btn-secondary {
            background-color: #e5e7eb;
            color: #374151;
        }

        .export-modal-btn-secondary:hover {
            background-color: #d1d5db;
        }

        .export-modal-btn-warning {
            background-color: #f59e0b;
            color: white;
        }

        .export-modal-btn-warning:hover {
            background-color: #d97706;
        }
    </style>
</head>
<body class="font-sans antialiased">
<div class="min-h-screen pl-64 bg-gray-50">
    <div class="flex">
        <!-- Sidebar -->
        @include('layouts.admin-sidebar')

        <!-- Main Content -->
        <div class="flex-1">
            <div class="p-4">
                <!-- Header Section - Simplified -->
                <div class="mb-4 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Manajemen Pemesanan</h1>
                        <p class="text-sm text-gray-600">Kelola pemesanan fasilitas</p>
                    </div>
                    <button onclick="exportData()" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg shadow text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2m0 0v-8m0 8l-4-2m4 2l4-2"></path>
                        </svg>
                        Export
                    </button>
                </div>

                <!-- Alert Messages -->
                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @if (session('success'))
                    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-4 text-sm flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Stats Cards - Compact -->
                <div class="grid grid-cols-4 gap-3 mb-4">
                    <div class="bg-white rounded-lg shadow p-3 border-l-4 border-blue-500">
                        <p class="text-gray-600 text-xs font-medium">Total</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $bookings->total() ?? 0 }}</p>
                    </div>
                    <div class="bg-white rounded-lg shadow p-3 border-l-4 border-yellow-500">
                        <p class="text-gray-600 text-xs font-medium">Pending</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ \App\Models\Booking::where('status', 'pending')->count() ?? 0 }}</p>
                    </div>
                    <div class="bg-white rounded-lg shadow p-3 border-l-4 border-green-500">
                        <p class="text-gray-600 text-xs font-medium">Disetujui</p>
                        <p class="text-2xl font-bold text-green-600">{{ \App\Models\Booking::where('status', 'approved')->count() ?? 0 }}</p>
                    </div>
                    <div class="bg-white rounded-lg shadow p-3 border-l-4 border-red-500">
                        <p class="text-gray-600 text-xs font-medium">Dibatalkan</p>
                        <p class="text-2xl font-bold text-red-600">{{ \App\Models\Booking::where('status', 'cancelled')->count() ?? 0 }}</p>
                    </div>
                </div>

                <!-- Filter Section - Compact -->
                <div class="bg-white rounded-lg shadow p-4 mb-4">
                    <form action="{{ route('admin.bookings.index') }}" method="GET" class="grid grid-cols-4 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Status</label>
                            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">Semua</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Tipe</label>
                            <select name="tipe_penyewa" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">Semua</option>
                                <option value="EO" {{ request('tipe_penyewa') == 'EO' ? 'selected' : '' }}>EO</option>
                                <option value="Komunitas" {{ request('tipe_penyewa') == 'Komunitas' ? 'selected' : '' }}>Komunitas</option>
                                <option value="UMKM" {{ request('tipe_penyewa') == 'UMKM' ? 'selected' : '' }}>UMKM</option>
                                <option value="Masyarakat Umum" {{ request('tipe_penyewa') == 'Masyarakat Umum' ? 'selected' : '' }}>Umum</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Urutkan</label>
                            <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="-created_at" {{ request('sort') == '-created_at' ? 'selected' : '' }}>Terbaru</option>
                                <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Terlama</option>
                                <option value="total_harga" {{ request('sort') == 'total_harga' ? 'selected' : '' }}>Harga Rendah</option>
                                <option value="-total_harga" {{ request('sort') == '-total_harga' ? 'selected' : '' }}>Harga Tinggi</option>
                            </select>
                        </div>
                        <div class="flex gap-2 items-end">
                            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg text-sm">
                                Filter
                            </button>
                            <a href="{{ route('admin.bookings.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-3 rounded-lg text-sm">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Table Container -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    @if($bookings->count())
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-900 text-white">
                                    <tr>
                                        <th class="px-4 py-2 text-left font-bold">Penyewa</th>
                                        <th class="px-4 py-2 text-left font-bold">Fasilitas</th>
                                        <th class="px-4 py-2 text-left font-bold">Mulai</th>
                                        <th class="px-4 py-2 text-left font-bold">Selesai</th>
                                        <th class="px-4 py-2 text-center font-bold">Hari</th>
                                        <th class="px-4 py-2 text-left font-bold">Tipe</th>
                                        <th class="px-4 py-2 text-right font-bold">Total</th>
                                        <th class="px-4 py-2 text-center font-bold">Status</th>
                                        <th class="px-4 py-2 text-center font-bold">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($bookings as $booking)
                                        <tr class="hover:bg-gray-50 transition-colors relative">
                                            <td class="px-4 py-2">
                                                <div class="font-semibold text-gray-900">{{ $booking->user->name ?? 'N/A' }}</div>
                                                <div class="text-xs text-gray-500">{{ $booking->user->email ?? 'N/A' }}</div>
                                            </td>
                                            <td class="px-4 py-2 text-gray-900">{{ $booking->facility->nama ?? 'N/A' }}</td>
                                            <td class="px-4 py-2 text-gray-700">{{ $booking->tanggal_mulai->format('d M Y') }}</td>
                                            <td class="px-4 py-2 text-gray-700">{{ $booking->tanggal_selesai->format('d M Y') }}</td>
                                            <td class="px-4 py-2 text-center text-gray-700">
                                                @php
                                                    $mulai = \Carbon\Carbon::parse($booking->tanggal_mulai);
                                                    $selesai = \Carbon\Carbon::parse($booking->tanggal_selesai);
                                                    $hari = abs($selesai->diffInDays($mulai)) + 1;
                                                @endphp
                                                {{ $hari }}
                                            </td>
                                            <td class="px-4 py-2">
                                                <span class="px-2 py-1 bg-indigo-100 text-indigo-700 rounded text-xs font-bold">
                                                    {{ ucfirst($booking->tipe_penyewa) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2 font-bold text-gray-900 text-right">
                                                @php
                                                    $hargaPerHari = $booking->facility->harga_per_hari ?? 0;
                                                    $total = max(0, abs($hargaPerHari * $hari));
                                                @endphp
                                                Rp {{ number_format($total, 0, ',', '.') }}
                                            </td>
                                            <td class="px-4 py-2 text-center">
                                                @if($booking->status == 'pending')
                                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-bold">Pending</span>
                                                @elseif($booking->status == 'approved')
                                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold">Disetujui</span>
                                                @elseif($booking->status == 'cancelled')
                                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-bold">Dibatalkan</span>
                                                @else
                                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-bold">Selesai</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-2 text-center">
                                                <div class="flex items-center justify-center gap-2">
                                                    <a href="{{ route('admin.bookings.show', $booking->id) }}"
                                                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-100 text-blue-600 hover:bg-blue-200 transition-colors"
                                                       title="Lihat Detail">
                                                        👁️
                                                    </a>

                                                    @if($booking->status == 'pending')
                                                        <button type="button"
                                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-green-100 text-green-600 hover:bg-green-200 transition-colors"
                                                                title="Setujui"
                                                                onclick="showActionModal('approve', {{ $booking->id }}, 'Setujui Pemesanan', 'Apakah Anda yakin ingin menyetujui pemesanan ini?')">
                                                            ✓
                                                        </button>

                                                        <button type="button"
                                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-100 text-red-600 hover:bg-red-200 transition-colors"
                                                                title="Tolak"
                                                                onclick="showActionModal('reject', {{ $booking->id }}, 'Tolak Pemesanan', 'Apakah Anda yakin ingin menolak pemesanan ini?')">
                                                            ✕
                                                        </button>
                                                    @endif

                                                    @if($booking->status != 'cancelled')
                                                        <button type="button"
                                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-orange-100 text-orange-600 hover:bg-orange-200 transition-colors"
                                                                title="Batalkan"
                                                                onclick="showActionModal('cancel', {{ $booking->id }}, 'Batalkan Pemesanan', 'Apakah Anda yakin ingin membatalkan pemesanan ini?')">
                                                            ⊘
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination - Compact -->
                        <div class="bg-gray-50 px-4 py-3 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-between gap-3">
                            <div class="text-xs text-gray-600">
                                Halaman {{ $bookings->currentPage() }} dari {{ $bookings->lastPage() }}
                                ({{ $bookings->total() }} total)
                            </div>
                            <div class="pagination-wrapper">
                                {{ $bookings->links('pagination::tailwind') }}
                            </div>
                        </div>
                        <style>
                            .pagination-wrapper {
                                display: flex;
                                justify-content: center;
                            }

                            .pagination-wrapper .pagination {
                                display: flex;
                                gap: 0.25rem;
                                list-style: none;
                                margin: 0;
                                padding: 0;
                            }

                            .pagination-wrapper .pagination li {
                                display: inline-block;
                            }

                            .pagination-wrapper .pagination li a,
                            .pagination-wrapper .pagination li span {
                                display: block;
                                padding: 0.375rem 0.625rem;
                                border: 1px solid #d1d5db;
                                border-radius: 0.375rem;
                                font-size: 0.75rem;
                                font-weight: 500;
                                transition: all 0.2s;
                                color: #4b5563;
                                text-decoration: none;
                            }

                            .pagination-wrapper .pagination li a:hover {
                                background-color: #f3f4f6;
                                border-color: #9ca3af;
                                color: #1f2937;
                            }

                            .pagination-wrapper .pagination li.active span {
                                background: linear-gradient(to right, #3b82f6, #1d4ed8);
                                color: white;
                                border-color: #2563eb;
                            }

                            .pagination-wrapper .pagination li.disabled span {
                                color: #9ca3af;
                                cursor: not-allowed;
                            }
                        </style>
                    @else
                        <div class="text-center py-12 px-4">
                            <p class="text-gray-600 text-sm font-semibold mb-1">Tidak ada pemesanan</p>
                            <p class="text-gray-500 text-xs">Coba ubah filter pencarian</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function exportData() {
    const exportModal = document.getElementById('exportModal');
    const exportOverlay = document.getElementById('exportOverlay');
    exportOverlay.classList.add('active');
}

function closeExportModal() {
    const exportOverlay = document.getElementById('exportOverlay');
    exportOverlay.classList.remove('active');
}

function confirmExport() {
    closeExportModal();
    // Tambahkan logic export di sini
    const successModal = document.getElementById('successModal');
    const successOverlay = document.getElementById('successOverlay');
    successOverlay.classList.add('active');
}

function closeSuccessModal() {
    const successOverlay = document.getElementById('successOverlay');
    successOverlay.classList.remove('active');
}

function showActionModal(type, bookingId, title, message) {
    const modalOverlay = document.getElementById('actionModalOverlay');
    const modalIcon = document.getElementById('actionModalIcon');
    const modalTitle = document.getElementById('actionModalTitle');
    const modalMessage = document.getElementById('actionModalMessage');
    const confirmBtn = document.getElementById('actionConfirmBtn');

    let iconClass, btnClass, btnText, action;

    if (type === 'approve') {
        iconClass = 'success';
        btnClass = 'modal-btn-success';
        btnText = 'Setujui';
        action = 'approve';
    } else if (type === 'reject') {
        iconClass = 'danger';
        btnClass = 'modal-btn-danger';
        btnText = 'Tolak';
        action = 'reject';
    } else if (type === 'cancel') {
        iconClass = 'warning';
        btnClass = 'modal-btn-warning';
        btnText = 'Batalkan';
        action = 'cancel';
    }

    // Update modal content
    modalIcon.textContent = type === 'approve' ? '✓' : type === 'reject' ? '✕' : '⊘';
    modalIcon.className = `modal-icon ${iconClass}`;
    modalTitle.textContent = title;
    modalMessage.textContent = message;

    // Update confirm button
    confirmBtn.textContent = btnText;
    confirmBtn.className = `modal-btn ${btnClass}`;
    confirmBtn.onclick = function() {
        submitBookingAction(action, bookingId);
    };

    // Show modal
    modalOverlay.classList.add('active');
}

function closeActionModal() {
    const modalOverlay = document.getElementById('actionModalOverlay');
    modalOverlay.classList.remove('active');
}

function submitBookingAction(action, bookingId) {
    const form = document.createElement('form');
    form.method = 'POST';

    if (action === 'approve') {
        form.action = '/admin/bookings/' + bookingId + '/approve';
    } else if (action === 'reject') {
        form.action = '/admin/bookings/' + bookingId + '/reject';
    } else if (action === 'cancel') {
        form.action = '/admin/bookings/' + bookingId + '/cancel';
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = csrfToken;
    form.appendChild(csrfInput);

    document.body.appendChild(form);
    form.submit();
}

// Close modal when clicking outside
document.addEventListener('DOMContentLoaded', function() {
    const exportOverlay = document.getElementById('exportOverlay');
    const successOverlay = document.getElementById('successOverlay');
    const actionOverlay = document.getElementById('actionModalOverlay');

    if (exportOverlay) {
        exportOverlay.addEventListener('click', function(e) {
            if (e.target === exportOverlay) {
                closeExportModal();
            }
        });
    }

    if (successOverlay) {
        successOverlay.addEventListener('click', function(e) {
            if (e.target === successOverlay) {
                closeSuccessModal();
            }
        });
    }

    if (actionOverlay) {
        actionOverlay.addEventListener('click', function(e) {
            if (e.target === actionOverlay) {
                closeActionModal();
            }
        });
    }
});
</script>

<!-- Export Modal -->
<div id="exportOverlay" class="export-modal-overlay">
    <div class="export-modal-content">
        <div class="export-modal-header">
            <div class="export-modal-icon">📥</div>
            <h3 class="export-modal-title">Export Data</h3>
        </div>
        <div class="export-modal-body">
            <p>Fitur export sedang dikembangkan. Data akan diexport dalam format CSV atau Excel.</p>
        </div>
        <div class="export-modal-footer">
            <button type="button" class="export-modal-btn export-modal-btn-secondary" onclick="closeExportModal()">
                Batal
            </button>
            <button type="button" class="export-modal-btn export-modal-btn-warning" onclick="confirmExport()">
                Export
            </button>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="successOverlay" class="export-modal-overlay">
    <div class="export-modal-content">
        <div class="export-modal-header">
            <div style="font-size: 28px; width: 48px; height: 48px; border-radius: 50%; background-color: #dcfce7; color: #15803d; display: flex; align-items: center; justify-content: center;">✓</div>
            <h3 class="export-modal-title">Berhasil!</h3>
        </div>
        <div class="export-modal-body">
            <p>Data pemesanan telah berhasil diexport. File akan didownload secara otomatis.</p>
        </div>
        <div class="export-modal-footer">
            <button type="button" class="export-modal-btn export-modal-btn-secondary" onclick="closeSuccessModal()">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Action Modal -->
<div id="actionModalOverlay" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <div id="actionModalIcon" class="modal-icon"></div>
            <h3 id="actionModalTitle" class="modal-title"></h3>
        </div>
        <div class="modal-body">
            <p id="actionModalMessage"></p>
        </div>
        <div class="modal-footer">
            <button type="button" class="modal-btn modal-btn-secondary" onclick="closeActionModal()">Batal</button>
            <button id="actionConfirmBtn" type="button" class="modal-btn"></button>
        </div>
    </div>
</div>
</body>
</html>
