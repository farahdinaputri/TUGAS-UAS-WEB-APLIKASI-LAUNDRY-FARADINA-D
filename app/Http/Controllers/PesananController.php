<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PesananController extends Controller
{
    // Menampilkan semua pesanan
    public function index()
    {
        $pesanans = Pesanan::with('layanan')->latest()->get();
        return view('pesanans.index', compact('pesanans'));
    }

    // Menampilkan form tambah pesanan
    public function create()
    {
        $layanans = Layanan::all();
        return view('pesanans.create', compact('layanans'));
    }

    // Menyimpan data pesanan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'layanan_id' => 'required|exists:layanans,id',
            'status' => 'required|string|in:pending,proses,selesai',
            'tanggal_pemesanan' => 'required|date',
            'bukti_pembayaran' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['nama_pelanggan', 'layanan_id', 'status', 'tanggal_pemesanan']);

        if ($request->hasFile('bukti_pembayaran')) {
            $data['bukti_pembayaran'] = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        }

        Pesanan::create($data);

        return redirect()->route('pesanans.index')->with('success', 'Pesanan berhasil ditambahkan.');
    }

    // Menampilkan form edit pesanan
    public function edit($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $layanans = Layanan::all();
        return view('pesanans.edit', compact('pesanan', 'layanans'));
    }

    // Menyimpan perubahan pesanan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'layanan_id' => 'required|exists:layanans,id',
            'status' => 'required|in:pending,proses,selesai',
            'tanggal_pemesanan' => 'required|date',
            'bukti_pembayaran' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $pesanan = Pesanan::findOrFail($id);

        $pesanan->nama_pelanggan = $request->nama_pelanggan;
        $pesanan->layanan_id = $request->layanan_id;
        $pesanan->status = $request->status;
        $pesanan->tanggal_pemesanan = $request->tanggal_pemesanan;

        if ($request->hasFile('bukti_pembayaran')) {
            if ($pesanan->bukti_pembayaran && Storage::disk('public')->exists($pesanan->bukti_pembayaran)) {
                Storage::disk('public')->delete($pesanan->bukti_pembayaran);
            }
            $pesanan->bukti_pembayaran = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        }

        $pesanan->save();

        return redirect()->route('pesanans.index')->with('success', 'Pesanan berhasil diperbarui.');
    }

    // Menghapus pesanan
    public function destroy($id)
    {
        $pesanan = Pesanan::findOrFail($id);

        if ($pesanan->bukti_pembayaran && Storage::disk('public')->exists($pesanan->bukti_pembayaran)) {
            Storage::disk('public')->delete($pesanan->bukti_pembayaran);
        }

        $pesanan->delete();

        return redirect()->route('pesanans.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}
