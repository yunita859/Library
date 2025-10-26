@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-6"> Daftar Buku</h2>

    @if($buku->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($buku as $b)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition duration-200">
                    @if($b->gambar)
                        <img src="{{ asset('storage/' . $b->gambar) }}" alt="{{ $b->nama_buku }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">
                            Tidak ada gambar
                        </div>
                    @endif

                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $b->nama_buku }}</h3>
                        <p class="text-sm text-gray-600 mb-1">Kategori: {{ $b->kategori }}</p>
                        <p class="text-sm text-gray-600 mb-3">Jumlah: {{ $b->jumlah_buku }}</p>

                        <a href="{{ route('siswa.buku.show', $b->id) }}" 
                           class="inline-block px-4 py-2 bg-yellow-700 text-white rounded-lg hover:bg-yellow-800 transition">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-500">Belum ada buku yang tersedia.</p>
    @endif
</div>
@endsection


