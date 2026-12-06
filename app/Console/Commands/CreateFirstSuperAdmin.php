<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Throwable;

class CreateFirstSuperAdmin extends Command
{
    protected $signature = 'super-admin:create-first';

    protected $description = 'Membuat akun Super Admin pertama jika belum tersedia';

    public function handle(): int
    {
        $tables = [
            'super_admin',
            'admin_kampus',
            'satpam',
            'pelapor_kehilangan',
        ];

        foreach ($tables as $table) {
            if (!Schema::hasTable($table)) {
                $this->error("Tabel {$table} tidak ditemukan.");
                return self::FAILURE;
            }
        }

        if (DB::table('super_admin')->exists()) {
            $this->error('Akun Super Admin sudah tersedia. Pembuatan akun pertama ditolak.');
            return self::FAILURE;
        }

        $nama = trim((string) $this->ask('Nama lengkap Super Admin'));

        if ($nama === '' || mb_strlen($nama) > 100) {
            $this->error('Nama wajib diisi dan maksimal 100 karakter.');
            return self::FAILURE;
        }

        $email = strtolower(trim((string) $this->ask('Email resmi Gunadarma')));

        $emailValidator = Validator::make(
            ['email' => $email],
            [
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:150',
                    'regex:/^[A-Z0-9._%+-]+@gunadarma\.ac\.id$/i',
                ],
            ],
            [
                'email.regex' => 'Email harus menggunakan domain @gunadarma.ac.id.',
                'email.email' => 'Format email tidak valid.',
                'email.max' => 'Email maksimal 150 karakter.',
            ]
        );

        if ($emailValidator->fails()) {
            foreach ($emailValidator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        foreach ($tables as $table) {
            if (DB::table($table)->where('email', $email)->exists()) {
                $this->error('Email sudah terdaftar pada sistem.');
                return self::FAILURE;
            }
        }

        $password = $this->secret('Masukkan kata sandi (minimal 12 karakter)');
        $confirmation = $this->secret('Ulangi kata sandi');

        if (!is_string($password) || $password === '') {
            $this->error('Kata sandi wajib diisi.');
            return self::FAILURE;
        }

        if ($password !== $confirmation) {
            $this->error('Konfirmasi kata sandi tidak cocok.');
            return self::FAILURE;
        }

        $passwordRule = Password::min(12)
            ->letters()
            ->numbers()
            ->symbols();

        if (!$passwordRule->passes('password', $password)) {
            $this->error(
                'Kata sandi minimal 12 karakter dan harus mengandung huruf, angka, serta simbol.'
            );

            return self::FAILURE;
        }

        $connection = DB::connection();
        $lockName = 'lf_gunadarma_first_super_admin';
        $lockAcquired = false;

        try {
            $lock = $connection->selectOne(
                'SELECT GET_LOCK(?, 10) AS acquired',
                [$lockName]
            );

            $lockAcquired = (int) ($lock->acquired ?? 0) === 1;

            if (!$lockAcquired) {
                $this->error('Tidak berhasil memperoleh pengunci database. Coba kembali.');
                return self::FAILURE;
            }

            DB::transaction(function () use ($nama, $email, $password, $tables) {
                // Periksa kembali setelah pengunci diperoleh.
                if (DB::table('super_admin')->exists()) {
                    throw new \RuntimeException(
                        'Akun Super Admin pertama sudah dibuat oleh proses lain.'
                    );
                }

                foreach ($tables as $table) {
                    if (DB::table($table)->where('email', $email)->exists()) {
                        throw new \RuntimeException(
                            'Email sudah digunakan oleh akun lain.'
                        );
                    }
                }

                DB::table('super_admin')->insert([
                    'nama' => $nama,
                    'email' => $email,
                    'password_hash' => Hash::make($password),
                ]);
            });

            $this->newLine();
            $this->info('Akun Super Admin pertama berhasil dibuat.');
            $this->line("Nama  : {$nama}");
            $this->line("Email : {$email}");
            $this->comment('Silakan masuk melalui halaman login aplikasi.');

            return self::SUCCESS;
        } catch (Throwable $exception) {
            report($exception);
            $this->error($exception->getMessage());

            return self::FAILURE;
        } finally {
            if ($lockAcquired) {
                $connection->selectOne(
                    'SELECT RELEASE_LOCK(?) AS released',
                    [$lockName]
                );
            }
        }
    }
}