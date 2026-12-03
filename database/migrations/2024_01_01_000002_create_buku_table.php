<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->id();
            $table->string('tittle', 100);
            $table->string('author', 100);
            $table->string('kategori', 100);
            $table->unsignedInteger('stok')->default(0);
            $table->timestamp('buat')->nullable();
            $table->timestamp('ubah')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
