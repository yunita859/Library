<?php


namespace App\Http\Controllers;


use App\Models\Buku;
use App\Models\Peminjaman;


class AdminController extends Controller
{
    public function index()
    { 
    $totalBuku = Buku::count();
    $totalPinjam = Peminjaman::count();
    return view('admin.dashboard', compact('totalBuku','totalPinjam'));
    }
}
