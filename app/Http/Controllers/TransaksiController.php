<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\TransaksiItem;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransaksiController extends Controller
{
    public function index()
    {
        try {
            $transaksi = Transaksi::with(['user', 'items.produk'])->latest()->get();

            // Tambahkan field stock_after pada tiap transaksi_item
            $transaksi->map(function ($trx) {
                $trx->items->map(function ($item) {
                    // Ambil total stok (akumulasi in - out) sampai transaksi ini
                    $qtyChange = $item->transaksi->jenis === 'in'
                        ? $item->jumlah
                        : -$item->jumlah;

                    // Hitung stok setelah transaksi ini
                    $stockAfter = \DB::table('transaksi_item as ti')
                        ->join('transaksi as t', 't.id', '=', 'ti.transaksi_id')
                        ->where('ti.produk_id', $item->produk_id)
                        ->where(function ($q) use ($item) {
                            $q->where('ti.created_at', '<', $item->created_at)
                                ->orWhere(function ($q2) use ($item) {
                                    $q2->where('ti.created_at', '=', $item->created_at)
                                        ->where('ti.id', '<=', $item->id); // antisipasi transaksi bersamaan
                                });
                        })
                        ->selectRaw("SUM(CASE WHEN t.jenis = 'in' THEN ti.jumlah ELSE -ti.jumlah END) as total")
                        ->value('total');

                    $item->qty_change = $qtyChange;
                    $item->stock_after = $stockAfter;

                    return $item;
                });
                return $trx;
            });

            return response()->json([
                'success' => true,
                'message' => 'Daftar transaksi berhasil diambil',
                'data' => $transaksi
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan',
                'errors' => $e->getMessage()
            ], 500);
        }
    }


    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:in,out',
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|exists:produk,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $transaksi = Transaksi::create([
                'id' => Str::uuid(),
                'user_id' => auth()->id(),
                'jenis' => $request->jenis,
            ]);

            foreach ($request->items as $item) {
                $produk = Produk::findOrFail($item['produk_id']);

                if ($request->jenis === 'out') {
                    if ($produk->stok < $item['jumlah']) {
                        DB::rollBack();
                        return response()->json([
                            'success' => false,
                            'message' => "Stok produk {$produk->nama_produk} tidak mencukupi",
                        ], 400);
                    }
                    $produk->stok -= $item['jumlah'];
                } else {
                    $produk->stok += $item['jumlah'];
                }
                $produk->save();

                TransaksiItem::create([
                    'id' => Str::uuid(),
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $produk->id,
                    'jumlah' => $item['jumlah'],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan',
                'data' => $transaksi->load('items.produk')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan',
                'errors' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $transaksi = Transaksi::with(['user', 'items.produk'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Detail transaksi berhasil diambil',
                'data' => $transaksi
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan',
                'errors' => $e->getMessage()
            ], 500);
        }
    }

}
