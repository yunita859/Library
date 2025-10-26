@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold text-[#4B2E05] mb-6">Daftar Peminjaman Buku</h1>

    @if (session('success'))
        <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-800 border border-green-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white shadow-md rounded-2xl border border-[#D4B996]">
        <table class="w-full text-sm text-left text-gray-700">
            <thead class="bg-[#D4B996] text-[#4B2E05] uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">No</th>
                    <th class="px-6 py-3">Nama Peminjam</th>
                    <th class="px-6 py-3">Nama Buku</th>
                    <th class="px-6 py-3 text-center">Jumlah</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Tanggal Pinjam</th>
                    <th class="px-6 py-3 text-center">Tanggal Kembali</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($peminjaman as $p)
                    <tr class="bg-white border-b hover:bg-[#FFF9F3]">
                        <td class="px-6 py-3 text-center">{{ $loop->iteration }}</td>
                        <td class="px-6 py-3">{{ $p->user->name ?? '-' }}</td>
                        <td class="px-6 py-3">{{ $p->buku->nama_buku ?? '-' }}</td>
                        <td class="px-6 py-3 text-center">{{ $p->jumlah }}</td>
                        <td class="px-6 py-3 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                @if($p->status == 'dipinjam')
                                    bg-yellow-100 text-yellow-800 border border-yellow-300
                                @elseif($p->status == 'dikembalikan')
                                    bg-green-100 text-green-800 border border-green-300
                                @else
                                    bg-gray-100 text-gray-700 border border-gray-300
                                @endif">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-center">{{ $p->tanggal_pinjam }}</td>
                        <td class="px-6 py-3 text-center">{{ $p->tanggal_kembali ?? '-' }}</td>
                        <td class="px-6 py-3 text-center">
                            <form action="{{ route('admin.peminjaman.status', $p->id) }}" method="POST" class="inline">
                                @csrf
                                <select name="status" onchange="this.form.submit()" 
                                    class="text-sm border rounded-lg px-2 py-1 focus:ring-[#4B2E05] focus:border-[#4B2E05]">
                                    <option value="dipinjam" {{ $p->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                    <option value="dikembalikan" {{ $p->status == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-gray-500 italic">
                            Belum ada data peminjaman buku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

