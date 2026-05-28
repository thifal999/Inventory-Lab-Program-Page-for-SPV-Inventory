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
        $table->unsignedBigInteger('user_id');
        $table->foreign('user_id')->references('user_id')->on('users')->cascadeOnDelete();
        $table->foreignId('aset_id')->constrained('asets')->onDelete('cascade');
        $table->date('tanggal_req');
        $table->integer('jumlah_request');
        $table->enum('status_req', ['Pending', 'Proses', 'Selesai', 'Reject'])->default('Pending');
        $table->text('keterangan_request');
        $table->timestamps();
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
