<?php

namespace Database\Seeders;


use App\Models\City;
use App\Models\District;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bulungan = City::where('code', '65.01')->firstOrFail();
        District::create(['city_id' => $bulungan->id, 'code' => '65.01.01', 'name' => 'Tanjung Palas']);
        District::create(['city_id' => $bulungan->id, 'code' => '65.01.05', 'name' => 'Tanjung Selor']);

        $malinau = City::where('code', '65.02')->firstOrFail();
        District::create(['city_id' => $malinau->id, 'code' => '65.02.01', 'name' => 'Mentarang']);
        District::create(['city_id' => $malinau->id, 'code' => '65.02.02', 'name' => 'Malinau Kota']);

        $nunukan = City::where('code', '65.03')->firstOrFail();
        District::create(['city_id' => $nunukan->id, 'code' => '65.03.01', 'name' => 'Sebatik']);
        District::create(['city_id' => $nunukan->id, 'code' => '65.03.02', 'name' => 'Nunukan']);

        $tarakan = City::where('code', '65.71')->firstOrFail();
        District::create(['city_id' => $tarakan->id, 'code' => '65.71.01', 'name' => 'Tarakan Barat']);
        District::create(['city_id' => $tarakan->id, 'code' => '65.71.02', 'name' => 'Tarakan Tengah']);
    }
}
