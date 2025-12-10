<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
public function up(): void
{
    Schema::create('kandidat', function (Blueprint $table) {
        $table->id();
        $table->string('nama_ketua');
        $table->string('nama_wakil');
        $table->string('foto');
        $table->text('visi_misi');
        $table->integer('nomor_urut');
        $table->timestamps();
    });
}
};
