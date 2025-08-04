<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900">
            📚 Dashboard SIMPUS
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 shadow-lg rounded-2xl p-6">
                <div class="mb-8">
                    <h3 class="text-2xl font-semibold text-gray-800">Halo, {{ Auth::user()->name }} 👋</h3>
                    <p class="text-gray-600 mt-2">Selamat datang di Sistem Manajemen Perpustakaan. Pilih menu untuk mulai mengelola data.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Card: Anggota -->
                    <a href="{{ route('anggota.index') }}"
                        class="group bg-white hover:bg-blue-50 border border-blue-200 p-6 rounded-xl shadow-sm transition-all duration-200">
                        <div class="flex items-center space-x-4">
                            <div class="text-3xl">👥</div>
                            <div>
                                <h4 class="text-lg font-semibold text-blue-700 group-hover:text-blue-900">Data Anggota</h4>
                                <p class="text-sm text-gray-600 mt-1">Informasi pengguna perpustakaan</p>
                            </div>
                        </div>
                    </a>

                    <!-- Card: Buku -->
                    <a href="{{ route('buku.index') }}"
                        class="group bg-white hover:bg-green-50 border border-green-200 p-6 rounded-xl shadow-sm transition-all duration-200">
                        <div class="flex items-center space-x-4">
                            <div class="text-3xl">📘</div>
                            <div>
                                <h4 class="text-lg font-semibold text-green-700 group-hover:text-green-900">Data Buku</h4>
                                <p class="text-sm text-gray-600 mt-1">Koleksi dan katalog buku</p>
                            </div>
                        </div>
                    </a>

                    <!-- Card: Peminjaman -->
                    <a href="{{ route('peminjaman.index') }}"
                        class="group bg-white hover:bg-yellow-50 border border-yellow-200 p-6 rounded-xl shadow-sm transition-all duration-200">
                        <div class="flex items-center space-x-4">
                            <div class="text-3xl">📖</div>
                            <div>
                                <h4 class="text-lg font-semibold text-yellow-700 group-hover:text-yellow-900">Peminjaman</h4>
                                <p class="text-sm text-gray-600 mt-1">Kelola transaksi peminjaman</p>
                            </div>
                        </div>
                    </a>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
