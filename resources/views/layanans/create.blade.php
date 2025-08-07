@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-12 px-6 py-8 bg-white rounded-2xl shadow-xl border border-gray-200">
    <h2 class="text-3xl font-extrabold text-purple-700 mb-8 text-center border-b pb-4">➕ Tambah Layanan Baru</h2>

    <form action="{{ route('layanans.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Nama Layanan -->
        <div>
            <label for="nama_layanan" class="block mb-2 text-sm font-medium text-gray-700">Nama Layanan</label>
            <input
                type="text"
                name="nama_layanan"
                id="nama_layanan"
                placeholder="Contoh: Cuci Mobil"
                class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500"
                required
            >
        </div>

        <!-- Harga -->
        <div>
            <label for="harga" class="block mb-2 text-sm font-medium text-gray-700">Harga (Rp)</label>
            <input
                type="number"
                name="harga"
                id="harga"
                placeholder="Contoh: 50000"
                class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500"
                required
            >
        </div>

        <!-- Tombol -->
        <div class="flex justify-between pt-4">
            <a href="{{ route('layanans.index') }}"
               class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold px-5 py-2 rounded-lg transition duration-200">
                ← Batal
            </a>
            <button type="submit"
                    class="bg-purple-700 hover:bg-purple-800 text-white font-bold px-6 py-2 rounded-lg shadow-md transition-all duration-300">
                💾 Simpan
            </button>
        </div>
    </form>
</div>
@endsection
