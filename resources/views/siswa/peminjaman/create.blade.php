@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="bg-[#FFF9F3] border border-[#D4B996] shadow-lg rounded-2xl p-8 max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold text-[#4B2E05] mb-6 text-center">📖 Form Peminjaman Buku</h1>

        @if (session('success'))
            <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-800 border border-green-300">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('siswa.peminjaman.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Nama Peminjam -->
            <div>
                <label class="block text-sm font-medium text-[#4B2E05] mb-1">Nama Peminjam</label>
                <input type="text" name="nama_peminjam" value="{{ Auth::user()->name }}" readonly
                       class="w-full border border-[#D4B996] bg-[#FAF3E0] rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#4B2E05]">
            </div>

            <!-- Nama Buku -->
            <div>
                <label class="block text-sm font-medium text-[#4B2E05] mb-1">Nama Buku</label>
                <select name="buku_id" class="w-full border border-[#D4B996] rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#4B2E05]" required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach ($buku as $b)
                        <option value="{{ $b->id }}">{{ $b->nama_buku }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Jumlah Buku -->
            <div>
                <label class="block text-sm font-medium text-[#4B2E05] mb-1">Jumlah Buku</label>
                <input type="number" name="jumlah" min="1" required
                       class="w-full border border-[#D4B996] rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#4B2E05]">
            </div>

            <!-- Tanggal Pinjam -->
            <div>
                <label class="block text-sm font-medium text-[#4B2E05] mb-1">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" value="{{ now()->toDateString() }}" required
                       class="w-full border border-[#D4B996] rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#4B2E05]">
            </div>

            <!-- Tanggal Kembali -->
            <div>
                <label class="block text-sm font-medium text-[#4B2E05] mb-1">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" required
                       class="w-full border border-[#D4B996] rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#4B2E05]">
            </div>

            <div class="flex justify-center pt-4">
                <button type="submit"
                    class="bg-[#4B2E05] text-white px-6 py-2 rounded-lg hover:bg-[#3A2404] transition">
                    Simpan Peminjaman
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
    