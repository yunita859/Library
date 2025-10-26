@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="bg-white shadow-md rounded-2xl p-6 border border-[#D4B996]">
        <h2 class="text-2xl font-bold text-[#4B2E05] mb-4">📚 Dashboard Admin</h2>

        <div class="space-y-3 text-gray-700">
            <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong>!</p>
            <p>Anda login sebagai <strong>Admin</strong>.</p>
            <p>Gunakan menu navigasi untuk mengelola buku dan memantau peminjaman.</p>
        </div>
    </div>
</div>
@endsection

