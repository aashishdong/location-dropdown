<?php

namespace Database\Seeders;

use App\Models\Municipality;
use Illuminate\Database\Seeder;
class MunicipalitySeeder extends Seeder
{
    public function run()
    {
        Municipality::insert([
            // Morang
            ['name' => 'Biratnagar', 'district_id' => 1],
            ['name' => 'Urlabari', 'district_id' => 1],

            // Sunsari
            ['name' => 'Itahari', 'district_id' => 2],
            ['name' => 'Dharan', 'district_id' => 2],

            // Dhanusha
            ['name' => 'Janakpur', 'district_id' => 3],

            // Parsa
            ['name' => 'Birgunj', 'district_id' => 4],
        ]);
    }
}

