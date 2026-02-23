<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Idol;

class IdolSeeder extends Seeder
{
    public function run(): void
    {
        Idol::create([
            'idl_name' => 'Chiquita',
            'idl_age' => 14,
            'idl_position' => 'ร้อง',
            'idl_nation' => 'Th',
            'idl_bnd_id' => 1
        ]);

        Idol::create([
            'idl_name' => 'Ruka',
            'idl_age' => 21,
            'idl_position' => 'แร็ป',
            'idl_nation' => 'Jp',
            'idl_bnd_id' => 1
        ]);

        Idol::create([
            'idl_name' => 'Ahyeon',
            'idl_age' => 16,
            'idl_position' => 'ร้อง',
            'idl_nation' => 'Kr',
            'idl_bnd_id' => 1
        ]);
    }
}