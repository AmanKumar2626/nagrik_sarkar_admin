<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiharBlocksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = require database_path('data/bihar_blocks.php');

        $rows = [];

        foreach ($data as $districtId => $blocks) {
            foreach ($blocks as $block) {
                $rows[] = [
                    'district_id' => $districtId,
                    'name'        => $block['name'],
                    'code'        => $block['code'],
                ];
            }
        }

        DB::table('blocks')->insert($rows);
    }
}
