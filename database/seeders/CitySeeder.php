<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $province = Province::where('code', 'KLUT')->firstOrFail();

        City::create(['province_id' => $province->id, 'code' => '65.01', 'name' => 'Kabupaten Bulungan']);
        City::create(['province_id' => $province->id, 'code' => '65.02', 'name' => 'Kabupaten Malinau']);
        City::create(['province_id' => $province->id, 'code' => '65.03', 'name' => 'Kabupaten Nunukan']);
        City::create(['province_id' => $province->id, 'code' => '65.71', 'name' => 'Kota Tarakan']);


    }
}
