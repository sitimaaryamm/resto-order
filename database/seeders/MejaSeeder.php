<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Meja;

class MejaSeeder extends Seeder
{
    public function run()
    {
        Meja::create(['table_number' => '1', 'status' => 'kosong']);
        Meja::create(['table_number' => '2', 'status' => 'kosong']);
        Meja::create(['table_number' => '3', 'status' => 'kosong']);
    }
}