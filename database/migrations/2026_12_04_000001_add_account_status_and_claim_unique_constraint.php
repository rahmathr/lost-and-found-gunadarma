<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplikat = DB::table('klaim')
            ->select('id_barang', 'id_pelapor', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('id_barang', 'id_pelapor')
            ->havingRaw('COUNT(*) > 1')
            ->first();

        if ($duplikat) {
            throw new \RuntimeException(
                'Migration dihentikan: ditemukan klaim ganda untuk kombinasi id_barang='
                . $duplikat->id_barang . ' dan id_pelapor=' . $duplikat->id_pelapor
                . '. Periksa data tersebut sebelum menjalankan migration kembali.'
            );
        }

        Schema::table('admin_kampus', function (Blueprint $table) {
            $table->boolean('status_aktif')->default(true)->after('password_hash');
        });

        Schema::table('satpam', function (Blueprint $table) {
            $table->boolean('status_aktif')->default(true)->after('password_hash');
        });

        Schema::table('klaim', function (Blueprint $table) {
            $table->unique(['id_barang', 'id_pelapor'], 'klaim_barang_pelapor_unique');
        });
    }

    public function down(): void
    {
        Schema::table('klaim', function (Blueprint $table) {
            $table->dropUnique('klaim_barang_pelapor_unique');
        });

        Schema::table('satpam', function (Blueprint $table) {
            $table->dropColumn('status_aktif');
        });

        Schema::table('admin_kampus', function (Blueprint $table) {
            $table->dropColumn('status_aktif');
        });
    }
};
