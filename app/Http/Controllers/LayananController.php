<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    // ✅ Pakai middleware DI DALAM CONSTRUCTOR
    public function __construct()
    {
        $this->middleware('auth'); // benar
    }

    public function index()
    {
        $layanans = Layanan::all();
        return view('layanans.index', compact('layanans'));
    }

   public function create()
{
    return view('layanans.create');
}

public function store(Request $request)
{
    $request->validate([
        'nama_layanan' => 'required|string|max:255',
        'harga' => 'required|numeric',
    ]);

    Layanan::create([
        'nama_layanan' => $request->nama_layanan,
        'harga' => $request->harga,
    ]);

    return redirect()->route('layanans.index')->with('success', 'Layanan berhasil ditambahkan');
}


    public function edit(Layanan $layanan)
    {
        return view('layanans.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $request->validate([
            'nama_layanan' => 'required',
            'harga' => 'required|numeric',
        ]);

        $layanan->update($request->all());

        return redirect()->route('layanans.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        $layanan->delete();
        return redirect()->route('layanans.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
