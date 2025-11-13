<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// ✅ baris ini penting!
use App\Http\Controllers\Controller;

class BarangController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // wajib login
    }

    public function index(Request $request)
    {
        $q = $request->query('q');

        $barangs = Barang::when($q, fn($qr) => 
                $qr->where('nama_barang', 'like', "%{$q}%")
                   ->orWhere('kode_barang', 'like', "%{$q}%"))
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('barang.index', compact('barangs', 'q'));
    }

    public function create()
    {
        $this->authorize('create', Barang::class);
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Barang::class);

        $validated = $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang|max:50',
            'nama_barang' => 'required|max:255',
            'kategori' => 'nullable|max:100',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('barang', 'public');
            $validated['gambar'] = $path;
        }

        Barang::create($validated);

        return redirect()->route('barang.index')->with('success','Barang berhasil ditambahkan.');
    }

    public function show(Barang $barang)
    {
        $this->authorize('view', $barang);
        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        $this->authorize('update', $barang);
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $this->authorize('update', $barang);

        $validated = $request->validate([
            'nama_barang' => 'required|max:255',
            'kategori' => 'nullable|max:100',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->hasFile('gambar')) {
            // delete old
            if ($barang->gambar && \Storage::disk('public')->exists($barang->gambar)) {
                \Storage::disk('public')->delete($barang->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('barang','public');
        }

        $barang->update($validated);

        return redirect()->route('barang.index')->with('success','Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $this->authorize('delete', $barang);

        if ($barang->gambar && \Storage::disk('public')->exists($barang->gambar)) {
            \Storage::disk('public')->delete($barang->gambar);
        }
        $barang->delete();

        return redirect()->route('barang.index')->with('success','Barang berhasil dihapus.');
    }
}