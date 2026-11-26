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
        Schema::create('prediksis', function (Blueprint $table) {
            $table->id('id_prediksi');
            $table->foreignId('id_kendaraan')->constrained('kendaraans', 'id_kendaraan')->onDelete('cascade');
            $table->enum('model', ['kilometer', 'tanggal']);
            $table->double('koefisien_a')->nullable();
            $table->double('koefisien_b')->nullable();
            $table->string('nilai_prediksi'); // Menyimpan angka km atau format tanggal YYYY-MM-DD
            $table->enum('status', ['terlambat', 'segera servis', 'belum waktunya'])->default('belum waktunya');
            $table->text('deteksi_kerusakan')->nullable(); // Output Rule Base R01-R09
            $table->date('tanggal_dihitung');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prediksis');
    }
};
