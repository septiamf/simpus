<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold">Edit Anggota</h2>
    </x-slot>

    <div class="p-6 max-w-xl mx-auto">
        <form action="{{ route('anggota.update', $anggota->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label>Nama</label>
                <input type="text" name="nama" value="{{ $anggota->nama }}" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label>Alamat</label>
                <input type="text" name="alamat" value="{{ $anggota->alamat }}" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label>Telepon</label>
                <input type="text" name="telepon" value="{{ $anggota->telepon }}" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Update</button>
                <a href="{{ route('anggota.index') }}" class="ml-2 text-gray-600">Kembali</a>
            </div>
        </form>
    </div>
</x-app-layout>
