<div
    class="flex flex-col fixed top-0 left-0 min-h-screen h-screen bg-gradient-to-b from-purple-900 via-purple-800 to-pink-900 w-64 shadow-2xl">
    <!-- Logo & Badge -->
    <div
        class="flex flex-col items-center justify-center h-24 bg-gradient-to-r from-purple-950 to-pink-950 border-b-2 border-purple-600">
        <img src="{{ asset('images/logopweb.png') }}" alt="Logo" class="h-8 w-40 mb-2">
        <div
            class="flex items-center gap-2 bg-gradient-to-r from-yellow-400 to-yellow-500 px-3 py-1 rounded-full shadow-lg">
            <span class="text-lg">👑</span>
            <span class="text-purple-900 text-xs font-bold">ADMIN PANEL</span>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-6">
        <ul class="space-y-3 px-4">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('admin.dashboard') }}"
                    class="group flex items-center px-4 py-3 text-purple-100 hover:bg-white/10 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-pink-500 to-purple-500 shadow-lg' : '' }}">
                    <div
                        class="p-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-white/20' : 'bg-white/5' }} group-hover:bg-white/20 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                    </div>
                    <span class="ml-3 font-semibold">Dashboard</span>
                </a>
            </li>

            <!-- Fasilitas -->
            <li>
                <a href="{{ route('admin.facility.index') }}"
                    class="group flex items-center px-4 py-3 text-purple-100 hover:bg-white/10 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.facility.*') ? 'bg-gradient-to-r from-pink-500 to-purple-500 shadow-lg' : '' }}">
                    <div
                        class="p-2 rounded-lg {{ request()->routeIs('admin.facility.*') ? 'bg-white/20' : 'bg-white/5' }} group-hover:bg-white/20 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                    </div>
                    <span class="ml-3 font-semibold">Fasilitas</span>
                </a>
            </li>

            <!-- Booking -->
            <li>
                <a href="{{ route('admin.bookings.index') }}"
                    class="group flex items-center px-4 py-3 text-purple-100 hover:bg-white/10 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.bookings.*') ? 'bg-gradient-to-r from-pink-500 to-purple-500 shadow-lg' : '' }}">
                    <div
                        class="p-2 rounded-lg {{ request()->routeIs('admin.bookings.*') ? 'bg-white/20' : 'bg-white/5' }} group-hover:bg-white/20 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                    <span class="ml-3 font-semibold">Booking</span>
                </a>
            </li>

            <!-- Profile -->
            <li>
                <a href="{{ route('admin.profile.edit') }}"
                    class="group flex items-center px-4 py-3 text-purple-100 hover:bg-white/10 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.profile.*') ? 'bg-gradient-to-r from-pink-500 to-purple-500 shadow-lg' : '' }}">
                    <div
                        class="p-2 rounded-lg {{ request()->routeIs('admin.profile.*') ? 'bg-white/20' : 'bg-white/5' }} group-hover:bg-white/20 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <span class="ml-3 font-semibold">Profile</span>
                </a>
            </li>
            <!-- Logout -->
            <li class="mt-4 pt-4 border-t border-purple-600/30">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="button" onclick="openLogoutModal()"
                        class="group flex items-center w-full px-4 py-3 text-purple-100 hover:bg-red-500/20 rounded-xl transition-all duration-300">
                        <div class="p-2 rounded-lg bg-white/5 group-hover:bg-red-500/30 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                        </div>
                        <span class="ml-3 font-semibold">Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    <!-- Logout Modal -->
    <div id="logoutModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden"
        style="z-index: 1000;">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Konfirmasi Logout</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">
                        Apakah Anda yakin ingin keluar dari sistem?
                    </p>
                </div>
                <div class="flex justify-center gap-4 mt-4">
                    <button type="button" onclick="closeLogoutModal()"
                        class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-300">
                        Tidak
                    </button>
                    <button type="button" onclick="document.querySelector('form').submit()"
                        class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-300">
                        Ya, Logout
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script untuk Modal -->
<script>
    function openLogoutModal() {
        document.getElementById('logoutModal').classList.remove('hidden');
    }

    function closeLogoutModal() {
        document.getElementById('logoutModal').classList.add('hidden');
    }

    // Menutup modal jika user mengklik area di luar modal
    window.onclick = function(event) {
        const modal = document.getElementById('logoutModal');
        if (event.target == modal) {
            closeLogoutModal();
        }
    }

    // Menutup modal dengan tombol ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeLogoutModal();
        }
    });
</script>
