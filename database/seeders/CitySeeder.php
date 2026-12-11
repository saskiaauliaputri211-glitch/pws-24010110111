<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'JABAR')->firstOrFail();

        City::create(['province_id' => $province->id, 'code' => '32.01', 'name' => 'Kabupaten Bogor']);
        City::create(['province_id' => $province->id, 'code' => '32.04', 'name' => 'Kabupaten Bandung']);
        City::create(['province_id' => $province->id, 'code' => '32.71', 'name' => 'Kota Bogor']);
        City::create(['province_id' => $province->id, 'code' => '32.73', 'name' => 'Kota Bandung']);
    }
}