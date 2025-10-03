<?php

namespace App\Http\Controllers;

use App\Models\Item;   // gunakan model Item
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // GET /api/items → ambil semua data
    public function index()
    {
        $items = Item::all();
        return response()->json([
            'message' => 'Data berhasil diambil',
            'data' => $items
        ], 200);
    }

    // POST /api/items → simpan data baru
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Simpan data ke DB
        $item = Item::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return response()->json([
            'message' => 'Data berhasil ditambahkan',
            'data' => $item
        ], 201);
    }

    // PUT /api/items/{id} → update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $item = Item::findOrFail($id);
        $item->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return response()->json([
            'message' => 'Data berhasil diperbarui',
            'data' => $item
        ], 200);
    }

    // DELETE /api/items/{id} → hapus data
    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ], 200);
    }
}
