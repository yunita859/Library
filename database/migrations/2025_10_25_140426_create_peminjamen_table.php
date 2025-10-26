<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
public function up(): void
{
Schema::create('peminjamans', function (Blueprint $table) {
$table->id();
$table->foreignId('user_id')->constrained()->onDelete('cascade');
$table->foreignId('buku_id')->constrained('bukus')->onDelete('cascade');
$table->integer('jumlah');
$table->enum('status', ['diproses','dipinjam','dikembalikan'])->default('diproses');
$table->date('tanggal_pinjam');
$table->date('tanggal_kembali');
$table->timestamps();
});
}

public function down(): void
{
Schema::dropIfExists('peminjamans');
}
};