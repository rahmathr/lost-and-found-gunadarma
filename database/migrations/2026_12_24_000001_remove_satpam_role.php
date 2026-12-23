<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('barang_ditemukan')) {
            DB::table('barang_ditemukan')
                ->where('sumber_penerimaan', 'Satpam')
                ->update(['sumber_penerimaan' => 'Langsung']);

            DB::table('barang_ditemukan')
                ->where('status', 'Diterima Satpam')
                ->update(['status' => 'Diterima Admin']);

            if (Schema::hasColumn('barang_ditemukan', 'id_satpam')) {
                Schema::table('barang_ditemukan', function (Blueprint $table) {
                    $table->dropForeign(['id_satpam']);
                    $table->dropColumn('id_satpam');
                });
            }
        }

        if (Schema::hasTable('riwayat_aktivitas') && Schema::hasColumn('riwayat_aktivitas', 'id_satpam')) {
            Schema::table('riwayat_aktivitas', function (Blueprint $table) {
                $table->dropForeign(['id_satpam']);
                $table->dropColumn('id_satpam');
            });
        }

        Schema::dropIfExists('satpam');
    }

    public function down(): void
    {
        throw new \RuntimeException(
            'Migrasi penghapusan role Satpam bersifat satu arah. Pulihkan dari backup database bila ingin mengembalikannya.'
        );
    }
};