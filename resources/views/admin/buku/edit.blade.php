@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white p-8 rounded-xl shadow-md">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Buku</h2>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-4 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="nama_buku" class="block text-sm font-medium text-gray-700">Nama Buku</label>
            <input type="text" name="nama_buku" id="nama_buku" value="{{ $buku->nama_buku }}" class="w-full mt-1 p-2 border border-gray-300 rounded-lg" required>
        </div>

        <div>
            <label for="kategori" class="block text-sm font-medium text-gray-700">Kategori</label>
            <input type="text" name="kategori" id="kategori" value="{{ $buku->kategori }}" class="w-full mt-1 p-2 border border-gray-300 rounded-lg" required>
        </div>

        <div>
            <label for="jumlah_buku" class="block text-sm font-medium text-gray-700">Jumlah Buku</label>
            <input type="number" name="jumlah_buku" id="jumlah_buku" value="{{ $buku->jumlah_buku }}" class="w-full mt-1 p-2 border border-gray-300 rounded-lg" required>
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi Buku</label>
            <textarea name="deskripsi" id="deskripsi" rows="3" class="w-full mt-1 p-2 border border-gray-300 rounded-lg">{{ $buku->deskripsi }}</textarea>
        </div>

        <div>
            <label for="gambar" class="block text-sm font-medium text-gray-700">Gambar Buku</label>
            <input type="file" name="gambar" id="gambar" accept="image/*" class="w-full mt-1 p-2 border border-gray-300 rounded-lg">
            @if ($buku->gambar)
                <img src="{{ asset('storage/' . $buku->gambar) }}" alt="Gambar Buku" class="mt-3 w-32 h-40 object-cover rounded-md">
            @endif
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.buku.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Update</button>
        </div>
    </form>
</div>
@endsection

