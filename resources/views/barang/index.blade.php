<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-800">Data Inventori</h2>
                @can('create', App\Models\Barang::class)
                    <a href="{{ route('barang.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        + Tambah Barang
                    </a>
                @endcan
            </div>

            <form method="GET" class="mb-4 flex gap-2">
                <input type="text" name="q" value="{{ $q ?? '' }}" class="border-gray-300 rounded w-full" placeholder="Cari nama atau kode...">
                <button class="px-3 py-2 bg-gray-100 border rounded hover:bg-gray-200">Cari</button>
            </form>

            @if(session('success'))
                <div class="mb-3 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
            @endif

            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-200 divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Kode</th>
                            <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Nama</th>
                            <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Kategori</th>
                            <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Stok</th>
                            <th class="px-3 py-2 text-left text-sm font-semibold text-gray-700">Harga</th>
                            <th class="px-3 py-2 text-center text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($barangs as $barang)
                            <tr>
                                <td class="px-3 py-2 text-sm">{{ $barang->kode_barang }}</td>
                                <td class="px-3 py-2 text-sm">{{ $barang->nama_barang }}</td>
                                <td class="px-3 py-2 text-sm">{{ $barang->kategori }}</td>
                                <td class="px-3 py-2 text-sm">{{ $barang->stok }}</td>
                                <td class="px-3 py-2 text-sm">Rp {{ number_format($barang->harga,0,',','.') }}</td>
                                <td class="px-3 py-2 text-sm text-center">
                                    <a href="{{ route('barang.show', $barang) }}" class="text-blue-600 hover:underline">Lihat</a>
                                    @can('update', $barang)
                                        <a href="{{ route('barang.edit', $barang) }}" class="ml-2 text-yellow-600 hover:underline">Edit</a>
                                    @endcan
                                    @can('delete', $barang)
                                        <form action="{{ route('barang.destroy', $barang) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('Hapus barang?')" class="ml-2 text-red-600 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-gray-500 py-3">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
