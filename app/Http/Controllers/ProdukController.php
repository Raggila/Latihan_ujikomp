<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Jenis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Untuk hapus file

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::with('jenis')->get()->map(function ($item) {
            $item->harga_setelah_diskon = $item->diskon ? $item->harga - ($item->harga * $item->diskon / 100) : $item->harga;
            return $item;
        });

        return view('home.produk.index', compact('produk'));
    }

    public function create()
    {
        $jenis = Jenis::all();
        return view('home.produk.create', compact('jenis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_id' => 'required|exists:jenis,id',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $filename = $request->hasFile('gambar') ? $request->file('gambar')->store('produk', 'public') : null;

        Produk::create([
            'jenis_id' => $request->jenis_id,
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'diskon' => $request->diskon,
            'gambar' => $filename,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $jenis = Jenis::all();
        return view('home.produk.edit', compact('produk', 'jenis'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_id' => 'required|exists:jenis,id',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $produk = Produk::findOrFail($id);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }

            $filenamex = $request->file('gambar')->store('produk', 'public');
        } else {
            $filenamex = $produk->gambar;
        }

        $produk->update([
            'jenis_id' => $request->jenis_id,
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'diskon' => $request->diskon,
            'gambar' => $filenamex,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    // ===========================
    // Method destroy (hapus produk)
    // ===========================
    public function destroy($id)
    {
        $produk = Produk::find($id);
        if($produk->gambar && $produk->gambar != 'NoPhoto.jpg' && file_exists(public_path('image/' . $produk->gambar))) {
            unlink(public_path('image/' . $produk->gambar));
        }
        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
