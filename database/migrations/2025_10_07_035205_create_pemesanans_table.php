<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained()->onDelete('cascade');
            $table->string('nama_pemesan');
            $table->integer('jumlah');
            $table->string('alamat');
            $table->enum('kurir', ['JNE', 'TIKI', 'POS Indonesia', 'Gojek', 'Grab']);
            $table->enum('metode_pembayaran', ['Transfer', 'COD']);
            $table->enum('status', ['pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])->default('pending');
            $table->unsignedBigInteger('total_harga')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
