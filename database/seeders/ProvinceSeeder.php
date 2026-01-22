<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    public function run()
    {
        Province::insert([
            ['id' => 1, 'name' => 'Koshi'],
            ['id' => 2, 'name' => 'Madhesh'],
            ['id' => 3, 'name' => 'Bagmati'],
            ['id' => 4, 'name' => 'Gandaki'],
        ]);
    }
}
