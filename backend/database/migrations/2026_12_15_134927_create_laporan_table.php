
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

            // Relasi dengan tabel pengguna
            $table->unsignedBigInteger('id_user');

            // Informasi laporan
            $table->string('judul');
            $table->string('kategori');
            $table->text('deskripsi');
            $table->text('lokasi');
            $table->string('foto')->nullable();

            // Status laporan
            $table->string('status')->default('menunggu');

            // Foreign key
            $table->foreign('id_user')
                  ->references('id_user')
                  ->on('pengguna')
                  ->restrictOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
