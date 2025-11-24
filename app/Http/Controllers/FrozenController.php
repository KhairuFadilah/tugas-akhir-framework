<?php

namespace App\Http\Controllers;

use App\Models\Frozen;
use Illuminate\Http\Request;

class FrozenController extends Controller
{
    public function index()
    {
    {
        $produkBebek = Frozen::where('jenis', 'bebek')->get();
        $produkIkan = Frozen::where('jenis', 'ikan')->get();
        $produkAyam = Frozen::where('jenis', 'ayam')->get();

        return view('frozen', compact('produkBebek', 'produkIkan', 'produkAyam'));
    }    }

    public function create()
    {
        return view('admin.frozen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required',
            'nama_produk' => 'required',
            'satuan' => 'required',
            'harga' => 'required|numeric',
            'keterangan' => 'required',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $fileName = time().'_'.$request->gambar->getClientOriginalName();
        $request->gambar->move(public_path('images'), $fileName);

        Frozen::create([
            'jenis' => $request->jenis,
            'nama_produk' => $request->nama_produk,
            'satuan' => $request->satuan,
            'harga' => $request->harga,
            'keterangan' => $request->keterangan,
            'gambar' => 'images/'.$fileName,
        ]);

        return redirect()->route('frozen.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $produk = Frozen::findOrFail($id);
        return view('admin.frozen.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $produk = Frozen::findOrFail($id);

        $request->validate([
            'jenis' => 'required',
            'nama_produk' => 'required',
            'satuan' => 'required',
            'harga' => 'required|numeric',
            'keterangan' => 'required',
            'gambar' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            if (file_exists(public_path($produk->gambar))) {
                unlink(public_path($produk->gambar));
            }
            $fileName = time().'_'.$request->gambar->getClientOriginalName();
            $request->gambar->move(public_path('images'), $fileName);
            $produk->gambar = 'images/'.$fileName;
        }

        $produk->update([
            'jenis' => $request->jenis,
            'nama_produk' => $request->nama_produk,
            'satuan' => $request->satuan,
            'harga' => $request->harga,
            'keterangan' => $request->keterangan,
            'gambar' => $produk->gambar,
        ]);

        return redirect()->route('frozen.index')->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy($id)
    {
        $produk = Frozen::findOrFail($id);
        if (file_exists(public_path($produk->gambar))) {
            unlink(public_path($produk->gambar));
        }
        $produk->delete();
        return redirect()->route('frozen.index')->with('success', 'Produk dihapus');
    }
}