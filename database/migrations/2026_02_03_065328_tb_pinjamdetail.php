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
        Schema::create('tb_pinjamdetail', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->increments('id_pinjamdetail');
            $table->unsignedInteger('id_pinjam');
            $table->foreign('id_pinjam')
                ->references('id_pinjam')
                ->on('tb_pinjam')
                ->onDelete('cascade');

            $table->unsignedInteger('id_buku');
            $table->foreign('id_buku')
                ->references('id_buku')
                ->on('tb_buku')
                ->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_pinjamdetail');
    }
};
