<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_menus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket');
            $table->unsignedInteger('harga_normal')->nullable();
            $table->unsignedInteger('harga_promo');
            $table->string('porsi');
            $table->json('isi_paket');
            $table->string('gambar')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_menus');
    }
};
