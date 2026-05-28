<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\NotaSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            NotaSeeder::class,
        ]);
    }
}