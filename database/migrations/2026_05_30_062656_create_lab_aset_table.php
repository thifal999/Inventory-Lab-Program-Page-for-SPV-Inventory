<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_aset', function (Blueprint $table) {
            $table->id();

            // Foreign key ke tabel labs
            $table->unsignedBigInteger('lab_id');
            $table->foreign('lab_id')
                  ->references('lab_id')
                  ->on('labs')
                  ->onDelete('cascade'); // Jika lab dihapus, data pivot ikut terhapus

            // Foreign key ke tabel asets
            $table->unsignedBigInteger('aset_id');
            $table->foreign('aset_id')
                  ->references('id')
                  ->on('asets')
                  ->onDelete('cascade'); // Jika aset dihapus, data pivot ikut terhapus

            // Kolom ekstra: stok aset yang dimiliki lab ini secara spesifik
            $table->integer('stok_di_lab')->default(0);

            $table->timestamps();

            // Pastikan kombinasi lab_id + aset_id tidak duplikat
            $table->unique(['lab_id', 'aset_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_aset');
    }
};
