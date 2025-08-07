@extends('layouts.app')

@section('content')
<div class="w-full px-6 py-8">
    <h1 class="text-3xl font-bold mb-6 text-purple-800 text-center">Daftar Layanan</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-end mb-4">
        <a href="{{ route('layanans.create') }}" class="bg-purple-700 hover:bg-purple-800 text-white px-6 py-2 rounded shadow">
            + Tambah Layanan
        </a>
    </div>

    <div class="overflow-x-auto rounded-lg shadow border border-gray-200">
        <table class="w-full text-sm text-left text-gray-700">
            <thead class="bg-purple-700 text-white uppercase text-sm">
                <tr>
                    <th class="px-6 py-3 border-r">No</th>
                    <th class="px-6 py-3 border-r">Nama Layanan</th>
                    <th class="px-6 py-3 border-r">Harga</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($layanans as $index => $layanan)
                <tr class="{{ $index % 2 == 0 ? 'bg-gray-100' : 'bg-white' }} hover:bg-purple-50">
                    <td class="px-6 py-4 border-r">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 border-r">{{ $layanan->nama_layanan }}</td>
                    <td class="px-6 py-4 border-r">Rp{{ number_format($layanan->harga, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center items-center gap-3">
                            <a href="{{ route('layanans.edit', $layanan->id) }}"
                               class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm shadow">Edit</a>
                            <form action="{{ route('layanans.destroy', $layanan->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm shadow">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-6 text-gray-500">Belum ada layanan yang tersedia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
