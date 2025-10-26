@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-10">
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-[#D4B996]">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            
            {{-- Gambar Buku --}}
            <div>
                <img src="{{ asset('storage/' . $buku->gambar) }}" 
                     alt="{{ $buku->nama_buku }}" 
                     class="w-full h-80 object-cover rounded-xl border border-[#D4B996] shadow">
            </div>

            {{-- Detail Buku + Form Pinjam --}}
            <div>
                <h2 class="text-3xl font-bold text-[#4B2E05] mb-2">{{ $buku->nama_buku }}</h2>
                <p class="text-gray-600 mb-2"><strong>Kategori:</strong> {{ $buku->kategori }}</p>
                <p class="text-gray-700 mb-4">{{ $buku->deskripsi }}</p>
                <p class="text-sm text-gray-500 mb-6">
                    Jumlah tersedia: 
                    <span class="{{ $buku->jumlah_buku < 1 ? 'text-red-600 font-semibold' : 'text-green-700 font-semibold' }}">
                        {{ $buku->jumlah_buku }}
                    </span>
                </p>

                {{-- Alert Sukses / Error --}}
                @if (session('success'))
                    <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-800 border border-green-300">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-800 border border-red-300">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Form Pinjam --}}
                <form action="{{ route('siswa.pinjam') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="buku_id" value="{{ $buku->id }}">

                    <div>
                        <label for="nama_peminjam" class="block text-sm font-medium text-gray-700 mb-1">Nama Peminjam</label>
                        <input type="text" id="nama_peminjam" value="{{ Auth::user()->name }}" disabled
                            class="w-full bg-gray-100 border border-gray-300 rounded-lg px-3 py-2 shadow-sm">
                    </div>

                    <div>
                        <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Buku</label>
                        <input type="number" id="jumlah" name="jumlah" min="1" 
                               max="{{ $buku->jumlah_buku }}"
                               class="w-24 border-gray-300 rounded-lg shadow-sm focus:ring-[#4B2E05] focus:border-[#4B2E05]" 
                               required {{ $buku->jumlah_buku < 1 ? 'disabled' : '' }}>
                    </div>

                    <div>
                        <label for="tanggal_pinjam" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pinjam</label>
                        <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" 
                               value="{{ date('Y-m-d') }}" 
                               class="border-gray-300 rounded-lg shadow-sm focus:ring-[#4B2E05] focus:border-[#4B2E05]" 
                               required {{ $buku->jumlah_buku < 1 ? 'disabled' : '' }}>
                    </div>

                    <div>
                        <label for="tanggal_kembali" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kembali</label>
                        <input type="date" id="tanggal_kembali" name="tanggal_kembali" 
                               min="{{ date('Y-m-d') }}"
                               class="border-gray-300 rounded-lg shadow-sm focus:ring-[#4B2E05] focus:border-[#4B2E05]" 
                               required {{ $buku->jumlah_buku < 1 ? 'disabled' : '' }}>
                    </div>

                    {{-- Tombol Pinjam --}}
                    <button type="submit"
                        class="mt-4 bg-[#4B2E05] hover:bg-[#6B4226] text-white px-5 py-2 rounded-lg shadow-md
                               {{ $buku->jumlah_buku < 1 ? 'opacity-50 cursor-not-allowed' : '' }}"
                        {{ $buku->jumlah_buku < 1 ? 'disabled' : '' }}>
                        {{ $buku->jumlah_buku < 1 ? 'Stok Habis' : 'Pinjam Sekarang' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


