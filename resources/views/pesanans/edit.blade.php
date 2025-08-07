@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10 px-6 py-8 bg-white shadow-xl rounded-2xl border border-gray-200">
    <h2 class="text-3xl font-bold text-purple-700 mb-8 border-b pb-3">✏️ Edit Data Pesanan</h2>

    <form action="{{ route('pesanans.update', $pesanan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Nama Pelanggan -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-700">Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan', $pesanan->nama_pelanggan) }}"
                class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:outline-none" required>
        </div>

        <!-- Layanan -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-700">Layanan</label>
            <select name="layanan_id"
                class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:outline-none bg-white" required>
                @foreach($layanans as $layanan)
                    <option value="{{ $layanan->id }}" {{ $pesanan->layanan_id == $layanan->id ? 'selected' : '' }}>
                        {{ $layanan->nama_layanan }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Tanggal Pemesanan -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-700">Tanggal Pemesanan</label>
            <input type="date" name="tanggal_pemesanan"
                value="{{ old('tanggal_pemesanan', $pesanan->tanggal_pemesanan) }}"
                class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:outline-none" required>
        </div>

        <!-- Bukti Pembayaran -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-700">Bukti Pembayaran</label>
            @if($pesanan->bukti_pembayaran)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $pesanan->bukti_pembayaran) }}" alt="Bukti"
                        class="h-40 w-auto rounded-md border shadow">
                </div>
            @endif
            <input type="file" name="bukti_pembayaran"
                class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:outline-none">
            <p class="text-sm text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti bukti pembayaran.</p>
        </div>

        <!-- Status -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-700">Status</label>
            <select name="status"
                class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:outline-none bg-white" required>
                <option value="pending" {{ $pesanan->status == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                <option value="proses" {{ $pesanan->status == 'proses' ? 'selected' : '' }}>⚙️ Proses</option>
                <option value="selesai" {{ $pesanan->status == 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
            </select>
        </div>

        <!-- Tombol -->
        <div class="pt-4 flex justify-between">
            <a href="{{ route('pesanans.index') }}" class="text-purple-600 hover:underline text-sm font-semibold">
                ← Kembali
            </a>

            <button type="submit"
                class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-6 py-2 rounded-lg shadow transition-all duration-200">
                💾 Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
