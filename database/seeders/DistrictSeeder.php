<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            '36.01' => [
                ['code' => '36.01.01', 'name' => 'Sumur'],
                ['code' => '36.01.02', 'name' => 'Cimanggu'],
            ],
            '36.02' => [
                ['code' => '36.02.01', 'name' => 'Malingping'],
                ['code' => '36.02.02', 'name' => 'Panggarangan'],
            ],
            '36.03' => [
                ['code' => '36.03.01', 'name' => 'Balaraja'],
                ['code' => '36.03.02', 'name' => 'Jayanti'],
            ],
            '36.04' => [
                ['code' => '36.04.05', 'name' => 'Kramatwatu'],
                ['code' => '36.04.06', 'name' => 'Waringinkurung'],
            ],
            '36.71' => [
                ['code' => '36.71.01', 'name' => 'Tangerang'],
                ['code' => '36.71.02', 'name' => 'Jatiuwung'],
            ],
            '36.72' => [
                ['code' => '36.72.01', 'name' => 'Cibeber'],
                ['code' => '36.72.02', 'name' => 'Cilegon'],
            ],
            '36.73' => [
                ['code' => '36.73.01', 'name' => 'Serang'],
                ['code' => '36.73.02', 'name' => 'Kasemen'],
            ],
            '36.74' => [
                ['code' => '36.74.01', 'name' => 'Serpong'],
                ['code' => '36.74.02', 'name' => 'Serpong Utara'],
            ],
        ];

        foreach ($districts as $cityCode => $rows) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($rows as $row) {
                District::create([
                    'city_id' => $city->id,
                    'code' => $row['code'],
                    'name' => $row['name'],
                ]);
            }
        }
    }
}
