<?php

namespace App\Http\Controllers;

use App\Models\Pakan;
use Illuminate\Http\Request;

class PakanController extends Controller
{
    public function index()
    {
        $produks = Pakan::all();
        return view('pakan', compact('produks'));
    }

    public function create()
    {
        return view('admin.pakan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_produk' => 'required',
            'kemasan' => 'required',
            'satuan' => 'required',
            'protein' => 'required|numeric',
            'nama_produk' => 'required',
            'harga_jual' => 'required|numeric',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $fileName = time().'_'.$request->gambar->getClientOriginalName();
        $request->gambar->move(public_path('images'), $fileName);

        Pakan::create([
            'kode_produk' => $request->kode_produk,
            'kemasan' => $request->kemasan,
            'satuan' => $request->satuan,
            'protein' => $request->protein,
            'nama_produk' => $request->nama_produk,
            'harga_jual' => $request->harga_jual,
            'gambar' => 'images/'.$fileName,
        ]);

        return redirect()->route('pakan.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $produk = Pakan::findOrFail($id);
        return view('admin.pakan.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $produk = Pakan::findOrFail($id);

        $request->validate([
            'kode_produk' => 'required',
            'kemasan' => 'required',
            'satuan' => 'required',
            'protein' => 'required|numeric',
            'nama_produk' => 'required',
            'harga_jual' => 'required|numeric',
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
            'kode_produk' => $request->kode_produk,
            'kemasan' => $request->kemasan,
            'satuan' => $request->satuan,
            'protein' => $request->protein,
            'nama_produk' => $request->nama_produk,
            'harga_jual' => $request->harga_jual,
            'gambar' => $produk->gambar,
        ]);

        return redirect()->route('pakan.index')->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy($id)
    {
        $produk = Pakan::findOrFail($id);
        if (file_exists(public_path($produk->gambar))) {
            unlink(public_path($produk->gambar));
        }
        $produk->delete();
        return redirect()->route('pakan.index')->with('success', 'Produk dihapus');
    }
}
