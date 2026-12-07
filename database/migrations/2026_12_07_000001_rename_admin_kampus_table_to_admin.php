<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('admin')) {
            throw new RuntimeException(
                'Migration dihentikan: tabel admin sudah tersedia.'
            );
        }

        if (!Schema::hasTable('admin_kampus')) {
            throw new RuntimeException(
                'Migration dihentikan: tabel admin_kampus tidak ditemukan.'
            );
        }

        Schema::rename('admin_kampus', 'admin');
    }

    public function down(): void
    {
        if (Schema::hasTable('admin_kampus')) {
            throw new RuntimeException(
                'Rollback dihentikan: tabel admin_kampus sudah tersedia.'
            );
        }

        if (!Schema::hasTable('admin')) {
            throw new RuntimeException(
                'Rollback dihentikan: tabel admin tidak ditemukan.'
            );
        }

        Schema::rename('admin', 'admin_kampus');
    }
};