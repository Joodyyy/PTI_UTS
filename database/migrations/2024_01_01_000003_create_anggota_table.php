<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggota', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->string('no_tlp', 20);
            $table->timestamp('buat')->nullable();
            $table->timestamp('ubah')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};
