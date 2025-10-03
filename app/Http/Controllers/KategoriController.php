<?php

namespace App\Http\Controllers;

use App\Models\KategoriProduk;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // Create
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama_kategori' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
            ]);

            $kategori = KategoriProduk::create([
                'nama_kategori' => $request->nama_kategori,
                'deskripsi' => $request->deskripsi,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Category created successfully',
                'data' => $kategori
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'errors' => $e->getMessage()
            ], 500);
        }
    }

    // Read All
    public function index()
    {
        try {
            $kategori = KategoriProduk::all();

            return response()->json([
                'success' => true,
                'message' => 'Category list retrieved successfully',
                'data' => $kategori
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'errors' => $e->getMessage()
            ], 500);
        }
    }

    // Read One
    public function show($id)
    {
        try {
            $kategori = KategoriProduk::findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Category retrieved successfully',
                'data' => $kategori
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found',
                'errors' => $e->getMessage()
            ], 404);
        }
    }

    // Update
    public function update(Request $request, $id)
    {
        try {
            $kategori = KategoriProduk::findOrFail($id);

            $request->validate([
                'nama_kategori' => 'nullable|string|max:255',
                'deskripsi' => 'nullable|string',
            ]);

            $kategori->update([
                'nama_kategori' => $request->nama_kategori ?? $kategori->nama_kategori,
                'deskripsi' => $request->deskripsi ?? $kategori->deskripsi,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Category updated successfully',
                'data' => $kategori
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'errors' => $e->getMessage()
            ], 500);
        }
    }

    // Delete
    public function destroy($id)
    {
        try {
            $kategori = KategoriProduk::findOrFail($id);
            $kategori->delete();

            return response()->json([
                'success' => true,
                'message' => 'Category deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'errors' => $e->getMessage()
            ], 500);
        }
    }
}
