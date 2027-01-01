<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_layanan', function (Blueprint $table): void {
            $table->id();
            $table->string('nama', 80)->unique();
            $table->timestamps();
        });
        Schema::create('layanan', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('kategori_layanan_id')->constrained('kategori_layanan')->restrictOnDelete();
            $table->string('kode', 20)->unique();
            $table->string('nama', 100);
            $table->string('jenis', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
        Schema::dropIfExists('kategori_layanan');
    }
};
