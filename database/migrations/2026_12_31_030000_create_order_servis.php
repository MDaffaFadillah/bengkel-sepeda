<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_servis', function (Blueprint $table): void {
            $table->id();
            $table->string('nomor', 24)->unique();
            $table->date('tanggal_servis');
            $table->string('kode_sepeda', 24);
            $table->foreignId('kategori_layanan_id')->constrained('kategori_layanan')->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('catatan', 500)->nullable();
            $table->string('status', 10)->default('draf');
            $table->string('foto')->nullable();
            $table->unsignedBigInteger('total_biaya');
            $table->timestamps();
            $table->index(['kategori_layanan_id', 'status', 'tanggal_servis']);
        });
        Schema::create('order_servis_detail', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_servis_id')->constrained('order_servis')->cascadeOnDelete();
            $table->foreignId('layanan_id')->constrained('layanan')->restrictOnDelete();
            $table->unsignedSmallInteger('jumlah');
            $table->unsignedInteger('tarif_satuan');
            $table->timestamps();
            $table->unique(['order_servis_id', 'layanan_id']);
        });
        Schema::create('counter_order_servis', function (Blueprint $table): void {
            $table->char('periode', 8)->primary();
            $table->unsignedInteger('urutan_terakhir');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('counter_order_servis');
        Schema::dropIfExists('order_servis_detail');
        Schema::dropIfExists('order_servis');
    }
};
