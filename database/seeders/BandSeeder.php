<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Band;   // <-- ต้องมีบรรทัดนี้

class BandSeeder extends Seeder
{
    public function run(): void
    {
        Band::create(['bnd_name' => 'Baby Monster']);
        Band::create(['bnd_name' => 'Aespa']);
        Band::create(['bnd_name' => 'Twice']);
    }
}