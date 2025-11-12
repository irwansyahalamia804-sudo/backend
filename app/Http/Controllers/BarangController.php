<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Http\Requests\StoreBarangRequest;
use App\Http\Requests\UpdateBarangRequest;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::all();
        return response()->json([
            'status' => 'success',
            'data' => $barang
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'barang_nama' => 'required|string|max:255',
            'barang_stok' => 'required|integer',
            'barang_harga_sewa' => 'required|numeric|min:1000',
        ]);

        // Buat ID unik (UUID atau uniqid)
        $barang_id = uniqid();

        $barang = Barang::create([
            'barang_id' => $barang_id,
            'barang_nama' => $request->barang_nama,
            'barang_stok' => $request->barang_stok,
            'barang_harga_sewa' => $request->barang_harga_sewa
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $barang
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $barang = barang::find($id);

        if (!$barang) {
            return response()->json([
                'status' => 'error',
                'message' => 'barang not found.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $barang
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Cari data barang berdasarkan ID
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'status' => 'error',
                'message' => 'Barang not found.'
            ], 404);
        }

        // Validasi hanya field yang dikirim (PATCH-friendly)
        $validated = $request->validate([
            'barang_nama' => 'sometimes|required|string|max:255',
            'barang_stok' => 'sometimes|required|integer',
            'barang_harga_sewa' => 'sometimes|required|numeric|min:1000',
        ]);

        // Update hanya field yang ada di request
        $barang->fill($validated);
        $barang->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Barang updated successfully.',
            'data' => $barang
        ], 200);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'status' => 'error',
                'message' => 'Barang not found.'
            ], 404);
        }

        $barang->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'barang deleted successfully.',
            'data' => $barang
        ], 200);
    }
}