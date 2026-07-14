<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_anggota', function (Blueprint $table) {
            $table->id('id_anggota');
            $table->string('nama', 100);
            $table->string('alamat', 255)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->date('tgl_daftar');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_anggota');
    }
};
