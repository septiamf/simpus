<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold">Tambah Anggota</h2>
    </x-slot>

    <div class="p-6 max-w-xl mx-auto">
        <form action="{{ route('anggota.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label>Nama</label>
                <input type="text" name="nama" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label>Alamat</label>
                <input type="text" name="alamat" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label>Telepon</label>
                <input type="text" name="telepon" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
                <a href="{{ route('anggota.index') }}" class="ml-2 text-gray-600">Kembali</a>
            </div>
        </form>
    </div>
</x-app-layout>
