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
        Schema::create('riwayat_servis', function (Blueprint $table) {
            $table->id('id_servis');
            $table->foreignId('id_kendaraan')->constrained('kendaraans', 'id_kendaraan')->onDelete('cascade');
            $table->date('tanggal_servis');
            $table->integer('kilometer');
            $table->string('jenis_servis');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_servis');
    }
};
