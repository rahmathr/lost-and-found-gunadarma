<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesan_laporan_kehilangan', function (Blueprint $table) {
            $table->bigIncrements('id_pesan');
            $table->unsignedInteger('id_laporan');
            $table->string('pengirim_role', 20);
            $table->unsignedInteger('id_pengirim');
            $table->text('pesan');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_laporan')
                ->references('id_laporan')
                ->on('laporan_kehilangan')
                ->onDelete('cascade');

            $table->index(['id_laporan', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan_laporan_kehilangan');
    }
};
