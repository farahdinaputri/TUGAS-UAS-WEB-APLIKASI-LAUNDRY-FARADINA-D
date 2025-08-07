@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

    <h1 class="text-3xl font-bold text-indigo-700 mb-10">Dashboard</h1>

    {{-- Kartu Info --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-6 mb-12">
        {{-- Layanan --}}
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-md rounded-xl p-6 hover:shadow-xl transition">
            <div class="text-sm opacity-80">Jumlah Layanan</div>
            <div class="text-4xl font-bold">{{ $jumlahLayanan }}</div>
            <a href="{{ route('layanans.index') }}" class="mt-4 inline-block text-sm underline hover:opacity-90">Lihat layanan →</a>
        </div>

        {{-- Pesanan --}}
        <div class="bg-gradient-to-r from-emerald-500 to-teal-400 text-white shadow-md rounded-xl p-6 hover:shadow-xl transition">
            <div class="text-sm opacity-80">Jumlah Pesanan</div>
            <div class="text-4xl font-bold">{{ $jumlahPesanan }}</div>
            <a href="{{ route('pesanans.index') }}" class="mt-4 inline-block text-sm underline hover:opacity-90">Lihat pesanan →</a>
        </div>
    </div>

    {{-- Tabel Pesanan Terbaru --}}
    <div class="bg-white border border-gray-200 shadow-md rounded-xl overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-blue-100 to-purple-100 border-b border-gray-300">
            <h2 class="text-lg font-semibold text-indigo-700">Pesanan Terbaru</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-gray-600 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3 font-medium">Nama Pelanggan</th>
                        <th class="px-6 py-3 font-medium">Layanan</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($pesananTerbaru as $pesanan)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-3">{{ $pesanan->nama_pelanggan }}</td>
                            <td class="px-6 py-3">{{ $pesanan->layanan->nama_layanan ?? '-' }}</td>
                            <td class="px-6 py-3">
                                <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full
                                    @if($pesanan->status == 'selesai') bg-green-100 text-green-700
                                    @elseif($pesanan->status == 'diproses') bg-yellow-100 text-yellow-700
                                    @else bg-red-100 text-red-600 @endif">
                                    {{ ucfirst($pesanan->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-center text-gray-500">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
