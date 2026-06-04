<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiharGramPanchayatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = require database_path('data/bihar_gram_panchayat.php');

        $rows = [];

        foreach ($data as $blockId => $grampanchayats) {
            foreach ($grampanchayats as $grampanchayat) {
                $rows[] = [
                    'block_id' => $blockId,
                    'name'        => $grampanchayat['name'],
                    'code'        => $grampanchayat['code'],
                ];
            }
        }

        DB::table('grampanchayat')->insert($rows);
    }
}
