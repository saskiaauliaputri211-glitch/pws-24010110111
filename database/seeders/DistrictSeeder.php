<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $kabBogor    = City::where('code', '32.01')->firstOrFail();
        $kabBandung  = City::where('code', '32.04')->firstOrFail();
        $kotaBogor   = City::where('code', '32.71')->firstOrFail();
        $kotaBandung = City::where('code', '32.73')->firstOrFail();

        District::create(['city_id' => $kabBogor->id, 'code' => '32.01.01', 'name' => 'Cibinong']);
        District::create(['city_id' => $kabBogor->id, 'code' => '32.01.02', 'name' => 'Gunung Putri']);

        District::create(['city_id' => $kabBandung->id, 'code' => '32.04.05', 'name' => 'Cileunyi']);
        District::create(['city_id' => $kabBandung->id, 'code' => '32.04.08', 'name' => 'Bojongsoang']);

        District::create(['city_id' => $kotaBogor->id, 'code' => '32.71.01', 'name' => 'Bogor Selatan']);
        District::create(['city_id' => $kotaBogor->id, 'code' => '32.71.02', 'name' => 'Bogor Timur']);

        District::create(['city_id' => $kotaBandung->id, 'code' => '32.73.01', 'name' => 'Sukasari']);
        District::create(['city_id' => $kotaBandung->id, 'code' => '32.73.02', 'name' => 'Coblong']);
    }
}