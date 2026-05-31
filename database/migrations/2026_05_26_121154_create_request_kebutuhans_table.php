<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('request_kebutuhans', function (Blueprint $table) {
        $table->id();

        // FK ke users
        $table->unsignedBigInteger('user_id');
        $table->foreign('user_id')
              ->references('user_id')
              ->on('users')
              ->cascadeOnDelete();

        // FK ke labs (sesuai ERD)
        $table->unsignedBigInteger('lab_id')->nullable();
        $table->foreign('lab_id')
              ->references('lab_id')
              ->on('labs')
              ->onDelete('set null');

        $table->date('tanggal_req');

        // Status header — sudah include Partially Approved dari awal
        $table->enum('status_req', [
            'Pending',
            'Approved',
            'Partially Approved',
            'Rejected'
        ])->default('Pending');

        $table->timestamps();

        // CATATAN: aset_id, jumlah_request, keterangan_request TIDAK ADA di sini
        // Semua data item ada di pivot table aset_request (file migration terpisah)
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_kebutuhas');
    }
};
