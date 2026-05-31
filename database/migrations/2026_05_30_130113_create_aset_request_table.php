<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aset_request', function (Blueprint $table) {
            $table->id();

            // FK ke tabel request_kebutuhans (header)
            $table->unsignedBigInteger('request_id');
            $table->foreign('request_id')
                  ->references('id')
                  ->on('request_kebutuhans')
                  ->onDelete('cascade'); // Jika request header dihapus, item pivot ikut terhapus

            // FK ke tabel asets
            $table->unsignedBigInteger('aset_id');
            $table->foreign('aset_id')
                  ->references('id')
                  ->on('asets')
                  ->onDelete('cascade');

            // Kolom ekstra di pivot (data per-item)
            $table->integer('jumlah_request');
            $table->text('keterangan_request')->nullable();

            // Status per-item (berbeda dengan status_req di header)
            $table->enum('status_item', ['Pending', 'Approved', 'Rejected'])
                  ->default('Pending');

            $table->timestamps();

            // Satu request tidak boleh request aset yang sama dua kali
            $table->unique(['request_id', 'aset_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aset_request');
    }
};
