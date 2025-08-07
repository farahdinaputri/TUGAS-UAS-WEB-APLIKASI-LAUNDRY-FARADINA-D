@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-8 bg-white rounded-xl shadow-md">
    <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center border-b pb-2">📝 Tambah Pesanan</h2>

    <form action="{{ route('pesanans.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <!-- Nama Pelanggan -->
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Nama Pelanggan</label>
            <input 
                type="text" 
                name="nama_pelanggan" 
                class="w-full border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-lg p-3" 
                placeholder="Masukkan nama pelanggan" 
                required>
        </div>

        <!-- Layanan -->
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Layanan</label>
            <select 
                name="layanan_id" 
                class="w-full border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-lg p-3" 
                required>
                <option value="">-- Pilih Layanan --</option>
                @foreach($layanans as $layanan)
                    <option value="{{ $layanan->id }}">
                        {{ $layanan->nama_layanan }} - Rp{{ number_format($layanan->harga, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Status -->
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Status</label>
            <select 
                name="status" 
                class="w-full border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-lg p-3" 
                required>
                <option value="pending">Pending</option>
                <option value="proses">Proses</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>

        <!-- Tanggal Pemesanan -->
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Tanggal Pemesanan</label>
            <input 
                type="date" 
                name="tanggal_pemesanan" 
                class="w-full border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-lg p-3" 
                required>
        </div>

        <!-- Bukti Pembayaran -->
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Bukti Pembayaran <span class="text-sm text-gray-500">(Opsional)</span></label>
            <input 
                type="file" 
                name="bukti_pembayaran" 
                class="w-full border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-lg p-3">
        </div>

        <!-- Tombol Simpan -->
        <div class="text-center pt-4">
            <button 
                type="submit" 
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg shadow">
                💾 Simpan Pesanan
            </button>
        </div>
    </form>
</div>
@endsection
