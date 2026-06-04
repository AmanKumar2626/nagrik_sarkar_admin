<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiharDistrictsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stateId = 4;

        $districts = [
            ['name' => 'Araria', 'code' => 'AR'],
            ['name' => 'Arwal', 'code' => 'AW'],
            ['name' => 'Aurangabad', 'code' => 'AU'],
            ['name' => 'Banka', 'code' => 'BA'],
            ['name' => 'Begusarai', 'code' => 'BE'],
            ['name' => 'Bhagalpur', 'code' => 'BH'],
            ['name' => 'Bhojpur', 'code' => 'BJ'],
            ['name' => 'Buxar', 'code' => 'BU'],
            ['name' => 'Darbhanga', 'code' => 'DA'],
            ['name' => 'East Champaran', 'code' => 'EC'],
            ['name' => 'Gaya', 'code' => 'GA'],
            ['name' => 'Gopalganj', 'code' => 'GO'],
            ['name' => 'Jamui', 'code' => 'JA'],
            ['name' => 'Jehanabad', 'code' => 'JE'],
            ['name' => 'Kaimur', 'code' => 'KA'],
            ['name' => 'Katihar', 'code' => 'KI'],
            ['name' => 'Khagaria', 'code' => 'KH'],
            ['name' => 'Kishanganj', 'code' => 'KS'],
            ['name' => 'Lakhisarai', 'code' => 'LA'],
            ['name' => 'Madhepura', 'code' => 'MA'],
            ['name' => 'Madhubani', 'code' => 'MD'],
            ['name' => 'Munger', 'code' => 'MU'],
            ['name' => 'Muzaffarpur', 'code' => 'MZ'],
            ['name' => 'Nalanda', 'code' => 'NA'],
            ['name' => 'Nawada', 'code' => 'NW'],
            ['name' => 'Patna', 'code' => 'PA'],
            ['name' => 'Purnia', 'code' => 'PU'],
            ['name' => 'Rohtas', 'code' => 'RO'],
            ['name' => 'Saharsa', 'code' => 'SA'],
            ['name' => 'Samastipur', 'code' => 'SM'],
            ['name' => 'Saran', 'code' => 'SR'],
            ['name' => 'Sheikhpura', 'code' => 'SH'],
            ['name' => 'Sheohar', 'code' => 'SO'],
            ['name' => 'Sitamarhi', 'code' => 'SI'],
            ['name' => 'Siwan', 'code' => 'SW'],
            ['name' => 'Supaul', 'code' => 'SU'],
            ['name' => 'Vaishali', 'code' => 'VA'],
            ['name' => 'West Champaran', 'code' => 'WC'],
        ];

        foreach ($districts as &$district) {
            $district['state_id'] = $stateId;
        }
        DB::table('districts')->insert($districts);

    }
}
