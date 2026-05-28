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
    Schema::create('pcs', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('lab_id');
        $table->foreign('lab_id')->references('lab_id')->on('labs')->cascadeOnDelete();
        $table->string('nomor_pc');
        $table->string('nama_pc');
        $table->enum('status_pc', ['Hidup', 'Mati', 'Rusak', 'Hilang']);
        $table->string('processor')->nullable();
        $table->string('ram')->nullable();
        $table->string('ssd')->nullable();
        $table->string('vga')->nullable();
        $table->string('motherboard')->nullable();
        $table->string('cpu_fan')->nullable();
        $table->text('keterangan')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pcs');
    }
};
