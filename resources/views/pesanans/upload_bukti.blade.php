@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10">
    <h2 class="text-2xl font-semibold mb-4">Upload Bukti Pembayaran</h2>

    <form action="{{ route('pesanans.upload', $pesanan) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="block font-medium">Nama Pelanggan:</label>
            <p>{{ $pesanan->nama_pelanggan }}</p>
        </div>

        <div>
            <label for="bukti_pembayaran" class="block font-medium">Bukti Pembayaran</label>
            <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" class="border border-gray-300 rounded px-4 py-2 w-full">
            @error('bukti_pembayaran')
                <div class="text-red-500 text-sm">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Upload</button>
    </form>
</div>
@endsection
