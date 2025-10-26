<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function index()
    {
        $buku = Buku::all();
        return view('siswa.dashboard', compact('buku'));
    }

    public function show($id)
    {
        $buku = Buku::findOrFail($id);
        return view('siswa.detail', compact('buku'));
    }

    public function pinjam(Request $request)
{
    $request->validate([
        'buku_id' => 'required|exists:bukus,id',
        'jumlah' => 'required|integer|min:1',
        'tanggal_pinjam' => 'required|date',
        'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
    ]);

    $buku = Buku::findOrFail($request->buku_id);

    // Cek stok buku
    if ($buku->jumlah_buku < $request->jumlah) {
        return back()->with('error', 'Stok buku tidak cukup!');
    }

    // Simpan ke tabel peminjaman
    Peminjaman::create([
        'user_id' => Auth::id(),
        'buku_id' => $buku->id,
        'jumlah' => $request->jumlah,
        'tanggal_pinjam' => $request->tanggal_pinjam,
        'tanggal_kembali' => $request->tanggal_kembali,
        'status' => 'Dipinjam',
    ]);

    // Kurangi stok buku
    $buku->jumlah_buku -= $request->jumlah;
    $buku->save();

   
    
    return redirect()->route('siswa.dashboard')->with('success', 'Buku berhasil dipinjam!');
}


}

