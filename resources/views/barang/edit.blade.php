<x-app-layout>
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Edit Barang</h2>

            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                    <ul class="list-disc ml-4">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-gray-700">Kode Barang</label>
                    <input type="text" class="w-full border-gray-300 rounded mt-1 bg-gray-100" value="{{ $barang->kode_barang }}" disabled>
                </div>

                <div>
                    <label class="block text-gray-700">Nama Barang</label>
                    <input type="text" name="nama_barang" class="w-full border-gray-300 rounded mt-1" value="{{ old('nama_barang', $barang->nama_barang) }}">
                </div>

                <div>
                    <label class="block text-gray-700">Kategori</label>
                    <input type="text" name="kategori" class="w-full border-gray-300 rounded mt-1" value="{{ old('kategori', $barang->kategori) }}">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700">Stok</label>
                        <input type="number" name="stok" class="w-full border-gray-300 rounded mt-1" value="{{ old('stok', $barang->stok) }}">
                    </div>
                    <div>
                        <label class="block text-gray-700">Harga</label>
                        <input type="text" name="harga" class="w-full border-gray-300 rounded mt-1" value="{{ old('harga', $barang->harga) }}">
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700">Gambar (opsional)</label>
                    @if($barang->gambar)
                        <div class="my-2">
                            <img src="{{ asset('storage/'.$barang->gambar) }}" alt="gambar" class="rounded-md w-32 h-32 object-cover border">
                        </div>
                    @endif
                    <input type="file" name="gambar" class="w-full border-gray-300 rounded mt-1">
                </div>

                <div>
                    <label class="block text-gray-700">Keterangan</label>
                    <textarea name="keterangan" rows="4" class="w-full border-gray-300 rounded mt-1">{{ old('keterangan', $barang->keterangan) }}</textarea>
                </div>

                <div class="flex gap-2 pt-4">
                    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update</button>
                    <a href="{{ route('barang.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>