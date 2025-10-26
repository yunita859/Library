@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-10">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-[#4B2E05]">Daftar Buku</h1>
        <a href="{{ route('admin.buku.create') }}"
           class="bg-[#4B2E05] hover:bg-[#6B4226] text-white px-5 py-2 rounded-lg shadow-md">
           + Tambah Buku
        </a>
    </div>

    <div class="relative overflow-x-auto shadow-lg border border-[#D4B996] rounded-2xl bg-[#FFF8F0]">
        <table class="w-full text-sm text-left text-[#4B2E05]">
            <thead class="text-xs uppercase bg-[#EBDDC3] text-[#4B2E05]">
                <tr>
                    <th scope="col" class="px-6 py-3">No</th>
                    <th scope="col" class="px-6 py-3">Nama Buku</th>
                    <th scope="col" class="px-6 py-3">Kategori</th>
                    <th scope="col" class="px-6 py-3">Gambar Buku</th>
                    <th scope="col" class="px-6 py-3">Jumlah Buku</th>
                    <th scope="col" class="px-6 py-3">Deskripsi Buku</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($buku as $index => $item)
                <tr class="bg-white border-b hover:bg-[#F6EAD4] transition">
                    <td class="px-6 py-4">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 font-semibold">{{ $item->nama_buku }}</td>
                    <td class="px-6 py-4">{{ $item->kategori }}</td>
                    <td class="px-6 py-4">
                        @if($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_buku }}"
                                 class="w-16 h-20 object-cover rounded-lg border border-[#D4B996] shadow-sm">
                        @else
                            <span class="text-gray-400 italic">Tidak ada gambar</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">{{ $item->jumlah_buku }}</td>
                    <td class="px-6 py-4 w-64">{{ $item->deskripsi }}</td>
                    <td class="px-6 py-4 text-center flex justify-center gap-3">
                        <a href="{{ route('admin.buku.edit', $item->id) }}"
                           class="text-[#4B2E05] font-semibold hover:text-[#6B4226]">Edit</a>
                        <form action="{{ route('admin.buku.destroy', $item->id) }}" method="POST" 
                              onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500 italic">Belum ada buku yang tersedia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection


