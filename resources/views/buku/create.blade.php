<x-app-layout>
    <div class="p-4">
        <h2 class="text-xl font-bold mb-4">Tambah Buku</h2>

        <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1">Judul</label>
                    <input type="text" name="judul" required minlength="3" class="w-full border rounded px-2 py-1">
                </div>

                <div>
                    <label class="block mb-1">Penulis</label>
                    <input type="text" name="penulis" required class="w-full border rounded px-2 py-1">
                </div>

                <div>
                    <label class="block mb-1">Tahun</label>
                    <input type="number" name="tahun" required class="w-full border rounded px-2 py-1">
                </div>

                <div>
                    <label class="block mb-1">Cover Buku</label>
                    <input type="file" name="cover" accept="image/*" class="w-full border rounded px-2 py-1">
                </div>
            </div>

            <div class="mt-6 flex items-center">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
                <a href="{{ route('buku.index') }}" class="ml-4 text-gray-600">Kembali</a>
            </div>
        </form>
    </div>
</x-app-layout>
