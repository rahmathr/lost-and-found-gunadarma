<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ResetTotalAplikasi extends Command
{
    protected $signature = 'app:reset-total';

    protected $description = 'Nonaktif sementara demi keamanan data aplikasi';

    public function handle(): int
    {
        $this->error('Perintah reset total sedang dinonaktifkan sementara.');
        $this->warn('Tidak ada database, akun, maupun file unggahan yang diubah.');
        $this->line('Jangan gunakan perintah ini sampai mekanisme reset yang aman tersedia.');

        return self::FAILURE;
    }
}