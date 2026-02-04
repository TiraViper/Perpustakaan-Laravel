<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tb_pinjam', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->increments('id_pinjam');

            $table->unsignedInteger('id_siswa');
            $table->foreign('id_siswa')
                ->references('id_siswa')
                ->on('tb_siswa')
                ->onDelete('cascade');

            $table->unsignedInteger('id_petugas');
            $table->foreign('id_petugas')
                ->references('id_petugas')
                ->on('tb_petugas')
                ->onDelete('cascade');

            $table->date('waktu_pinjam');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_pinjam');
    }
};
