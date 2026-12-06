<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('klaim', function (Blueprint $table) {
            $table->index('id_barang', 'klaim_id_barang_index');
            $table->dropUnique('klaim_barang_pelapor_unique');
        });
    }

    public function down(): void
    {
        $duplicates = DB::table('klaim')
            ->select('id_barang', 'id_pelapor')
            ->groupBy('id_barang', 'id_pelapor')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicates) {
            throw new RuntimeException(
                'Indeks unik tidak dapat dipulihkan karena terdapat riwayat klaim berulang.'
            );
        }

        Schema::table('klaim', function (Blueprint $table) {
            $table->unique(
                ['id_barang', 'id_pelapor'],
                'klaim_barang_pelapor_unique'
            );
            $table->dropIndex('klaim_id_barang_index');
        });
    }
};