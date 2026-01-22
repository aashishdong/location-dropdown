<?php

namespace Database\Seeders;

use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run()
    {
        District::insert([
            // Koshi
            ['id' => 1, 'name' => 'Morang', 'province_id' => 1],
            ['id' => 2, 'name' => 'Sunsari', 'province_id' => 1],

            // Madhesh
            ['id' => 3, 'name' => 'Dhanusha', 'province_id' => 2],
            ['id' => 4, 'name' => 'Parsa', 'province_id' => 2],
        ]);
    }
}

