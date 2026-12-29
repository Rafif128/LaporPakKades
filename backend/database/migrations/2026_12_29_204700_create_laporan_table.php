<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('laporan', function (Blueprint $table) {
        $table->id('id_laporan');
        $table->foreignId('id_user')->constrained('pengguna', 'id_user')->onDelete('cascade');
        $table->string('kategori'); // Air, Jalan, Listrik, Lainnya
        $table->text('isi_laporan');
        $table->string('foto_bukti')->nullable();
        $table->string('status')->default('Menunggu'); // Menunggu, Diproses, Selesai, Ditolak
        $table->text('tanggapan_desa')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('laporan');
}
};
