<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold">Data Anggota</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                {{-- ✅ TOMBOL TAMBAH ANGGOTA --}}
                <div class="mb-4">
                    <a href="{{ route('anggota.create') }}" class="bg-blue-600 text-dark px-4 py-2 rounded hover:bg-blue-700">+ Tambah Anggota</a>
                </div>

                {{-- ✅ TABEL ANGGOTA --}}
                <table class="min-w-full table-auto border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="text-left px-4 py-2 border">Nama</th>
                            <th class="text-left px-4 py-2 border">Alamat</th>
                            <th class="text-left px-4 py-2 border">Telepon</th>
                            <th class="text-left px-4 py-2 border">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($anggotas as $anggota)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 border">{{ $anggota->nama }}</td>
                            <td class="px-4 py-2 border">{{ $anggota->alamat }}</td>
                            <td class="px-4 py-2 border">{{ $anggota->telepon }}</td>
                            <td class="px-4 py-2 border">
                                <a href="{{ route('anggota.edit', $anggota->id) }}" class="text-blue-500 hover:underline mr-2">Edit</a>
                                <form action="{{ route('anggota.destroy', $anggota->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin ingin hapus?')" class="text-red-500 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
