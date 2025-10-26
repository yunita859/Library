<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
protected $fillable = ['nama_buku','kategori','gambar','jumlah_buku','deskripsi'];
}