@csrf
<div class="mb-4">
    <label class="block mb-1">Nama Layanan</label>
    <input type="text" name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan ?? '') }}" class="w-full border rounded p-2">
    @error('nama_layanan')
        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label class="block mb-1">Harga (Rp)</label>
    <input type="number" name="harga" value="{{ old('harga', $layanan->harga ?? '') }}" class="w-full border rounded p-2">
    @error('harga')
        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Simpan</button>
