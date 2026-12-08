<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('crm_templates', function (Blueprint $table) {
            $table->id();
            $table->string('kode_template')->unique();
            $table->string('judul_template');
            $table->enum('kategori', ['Konfirmasi', 'Pengingat H-1', 'Follow-Up H+1', 'Umum'])->default('Umum');
            $table->text('isi_pesan');
            $table->enum('status_aktif', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('crm_templates');
    }
};