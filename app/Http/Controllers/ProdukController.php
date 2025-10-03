<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // Create
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama_produk' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
                'kategori_id' => 'required|exists:kategori_produk,id'
            ]);

            $gambarPath = null;

            if ($request->hasFile('gambar')) {
                $file = $request->file('gambar');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('produk'), $fileName);

                // Simpan url relatif
                $gambarPath = url('produk/' . $fileName);
            }

            $produk = Produk::create([
                'nama_produk' => $request->nama_produk,
                'deskripsi' => $request->deskripsi,
                'gambar' => $gambarPath,
                'kategori_id' => $request->kategori_id,
                'stok' => 0,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Product created successfully',
                'data' => $produk->load('kategori')
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'errors' => $e->getMessage()
            ], 500);
        }
    }

    // Update
    public function update(Request $request, $id)
    {
        try {
            $produk = Produk::findOrFail($id);

            $request->validate([
                'nama_produk' => 'nullable|string|max:255',
                'deskripsi' => 'nullable|string',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
                'kategori_id' => 'nullable|exists:kategori_produk,id'
            ]);

            $gambarPath = $produk->gambar;

            if ($request->hasFile('gambar')) {
                // Hapus file lama kalau ada
                if ($produk->gambar) {
                    $oldPath = public_path(parse_url($produk->gambar, PHP_URL_PATH));
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }

                $file = $request->file('gambar');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('produk'), $fileName);

                $gambarPath = url('produk/' . $fileName);
            }

            $produk->update([
                'nama_produk' => $request->nama_produk ?? $produk->nama_produk,
                'deskripsi' => $request->deskripsi ?? $produk->deskripsi,
                'gambar' => $gambarPath,
                'kategori_id' => $request->kategori_id ?? $produk->kategori_id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully',
                'data' => $produk->load('kategori')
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
            $produk = Produk::findOrFail($id);

            // hapus file juga
            if ($produk->gambar) {
                $oldPath = public_path(parse_url($produk->gambar, PHP_URL_PATH));
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $produk->delete();

            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully'
            ], 200);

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
            $produk = Produk::with('kategori')->get();

            return response()->json([
                'success' => true,
                'message' => 'Product list retrieved successfully',
                'data' => $produk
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
            $produk = Produk::with('kategori')->findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Product retrieved successfully',
                'data' => $produk
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
                'errors' => $e->getMessage()
            ], 404);
        }
    }
}
