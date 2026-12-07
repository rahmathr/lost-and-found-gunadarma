<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('klaim', function (Blueprint $table) {
            $table->unsignedInteger('id_laporan')
                ->nullable()
                ->after('id_pelapor');

            $table->foreign('id_laporan')
                ->references('id_laporan')
                ->on('laporan_kehilangan')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('klaim', function (Blueprint $table) {
            $table->dropForeign(['id_laporan']);
            $table->dropColumn('id_laporan');
        });
    }
};
