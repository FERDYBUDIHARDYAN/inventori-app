<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // GET /api/barang
    public function index()
    {
        return response()->json([
            'status' => true,
            'message' => 'Data barang berhasil diambil',
            'data' => Barang::all()
        ], 200);
    }

    // POST /api/barang
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string',
            'harga' => 'required|integer',
        ]);

        $barang = Barang::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Barang berhasil ditambahkan',
            'data' => $barang
        ], 201);
    }

    // DELETE /api/barang/{id}
    public function destroy($id)
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'status' => false,
                'message' => 'Barang tidak ditemukan',
                'data' => null
            ], 404);
        }

        $barang->delete();

        return response()->json([
            'status' => true,
            'message' => 'Barang berhasil dihapus',
            'data' => null
        ], 200);
    }
}
