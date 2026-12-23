<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('failed_jobs');
    }

    public function down(): void
    {
        throw new \RuntimeException(
            'Tabel failed_jobs dihapus oleh migrasi ini. Jalankan ulang definisi 2026_11_25_004525_create_failed_jobs_table bila ingin memulihkannya.'
        );
    }
};