@extends('layouts.app')

@section('content')
<div class="w-full px-6 py-8">
    <h2 class="text-3xl font-bold mb-6 text-purple-800 text-center">Daftar Pesanan</h2>

    <!-- Tombol Tambah -->
    <div class="flex justify-end mb-4">
        <a href="{{ route('pesanans.create') }}" class="bg-purple-700 hover:bg-purple-800 text-white px-5 py-2 rounded shadow">
            + Tambah Pesanan
        </a>
    </div>

    <div class="overflow-x-auto bg-white border border-gray-200 rounded-lg shadow">
        <table class="min-w-full text-sm text-gray-700">
            <thead class="bg-purple-700 text-white uppercase text-sm">
                <tr>
                    <th class="py-3 px-6 border-r">Nama</th>
                    <th class="py-3 px-6 border-r">Layanan</th>
                    <th class="py-3 px-6 border-r">Status</th>
                    <th class="py-3 px-6 border-r">Tanggal</th>
                    <th class="py-3 px-6 border-r">Bukti</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesanans as $index => $pesanan)
                    <tr class="{{ $index % 2 == 0 ? 'bg-gray-100' : 'bg-white' }} hover:bg-purple-50 transition">
                        <td class="py-3 px-6 border-r">{{ $pesanan->nama_pelanggan }}</td>
                        <td class="py-3 px-6 border-r">{{ $pesanan->layanan->nama_layanan ?? '-' }}</td>
                        <td class="py-3 px-6 border-r">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'selesai' => 'bg-green-100 text-green-800',
                                    'batal' => 'bg-red-100 text-red-800',
                                    'proses' => 'bg-blue-100 text-blue-800',
                                ];
                            @endphp
                            <span class="px-2 py-1 rounded text-xs font-semibold {{ $statusColors[$pesanan->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($pesanan->status) }}
                            </span>
                        </td>
                        <td class="py-3 px-6 border-r">
                            {{ \Carbon\Carbon::parse($pesanan->tanggal_pemesanan)->format('d M Y') }}
                        </td>
                        <td class="py-3 px-6 border-r">
                            @if($pesanan->bukti_pembayaran)
                                <a href="{{ asset('storage/' . $pesanan->bukti_pembayaran) }}" target="_blank"
                                   class="text-blue-600 underline hover:text-blue-800">Lihat</a>
                            @else
                                <span class="text-gray-500 italic">Belum ada</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-center">
                            <div class="flex justify-center items-center gap-3">
                                <!-- Edit -->
                                <a href="{{ route('pesanans.edit', $pesanan->id) }}"
                                   class="bg-blue-500 hover:bg-blue-600 text-white text-xs px-3 py-1 rounded shadow">
                                    Edit
                                </a>

                                <!-- Hapus -->
                                <form action="{{ route('pesanans.destroy', $pesanan->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')"
                                      class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white text-xs px-3 py-1 rounded shadow">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-gray-500 py-6">Belum ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
