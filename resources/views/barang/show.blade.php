<x-app-layout>
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Detail Barang</h2>

            <div class="space-y-2 text-gray-700">
                <p><strong>Kode:</strong> {{ $barang->kode_barang }}</p>
                <p><strong>Nama:</strong> {{ $barang->nama_barang }}</p>
                <p><strong>Kategori:</strong> {{ $barang->kategori }}</p>
                <p><strong>Stok:</strong> {{ $barang->stok }}</p>
                <p><strong>Harga:</strong> Rp {{ number_format($barang->harga, 0, ',', '.') }}</p>
                <p><strong>Keterangan:</strong><br>{!! nl2br(e($barang->keterangan)) !!}</p>
            </div>

            @if($barang->gambar)
                <div class="mt-4">
                    <img src="{{ asset('storage/'.$barang->gambar) }}" alt="gambar" class="rounded-md border w-48 h-48 object-cover">
                </div>
            @endif

            <div class="mt-6 flex gap-2">
                <a href="{{ route('barang.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Kembali</a>
                @can('update', $barang)
                    <a href="{{ route('barang.edit', $barang) }}" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">Edit</a>
                @endcan
            </div>
        </div>
    </div>
</x-app-layout>