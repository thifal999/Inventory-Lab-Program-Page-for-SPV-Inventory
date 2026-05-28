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
    Schema::create('asets', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('lab_id')->nullable();
        $table->foreign('lab_id')->references('lab_id')->on('labs')->cascadeOnDelete();
        $table->string('nama_aset');
        $table->integer('jumlah_aset');
        $table->integer('jumlah_aset_rusak')->default(0);
        $table->string('kategori');
        $table->string('lokasi'); // 'Gudang' atau 'Lab'
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asets');
    }
};
