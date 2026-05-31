<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('users', function (Blueprint $table) {
        $table->id('user_id');
        $table->foreignId('lab_id')->nullable()->constrained('labs', 'lab_id')->onDelete('set null');
        $table->string('nama');
        $table->string('nim', 20)->nullable(); // ← PINDAHKAN KE SINI
        $table->string('username')->unique();
        $table->string('password');
        $table->string('role');
        $table->boolean('status_aktif')->default(true);
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
