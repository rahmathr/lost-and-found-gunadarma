<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Data dasar untuk pengembangan lokal.
        $this->call([
            KampusSeeder::class,
        ]);
    }
}
