<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CitizensSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stateId = 4;
        $districtId = 1;

        $blockId = DB::table('blocks')
            ->where('district_id', $districtId)
            ->value('id');

        if (!$blockId) {
            $blockId = 1;
        }

        $gpId = DB::table('grampanchayat')
            ->where('block_id', $blockId)
            ->value('id');

        if (!$gpId) {
            $gpId = 1;
        }

        $now = now();
        $rows = [];

        for ($i = 1; $i <= 15; $i++) {
            $rows[] = [
                'name' => 'Citizen ' . $i,
                'phone' => (string) (9000000000 + $i),
                'password' => Hash::make('password'),
                'email' => 'citizen' . $i . '@example.com',
                'aadhaar' => (string) (400000000000 + $i),
                'gender' => ['male', 'female', 'other'][($i - 1) % 3],
                'dob' => now()->subYears(20 + $i)->toDateString(),
                'state_id' => $stateId,
                'district_id' => $districtId,
                'block_id' => $blockId,
                'gp_id' => $gpId,
                'village' => 'Village ' . $i,
                'pincode' => (string) (800000 + $i),
                'address' => 'Address line ' . $i,
                'is_verified' => $i % 2 === 0,
                'citizen_code' => 'CIT' . str_pad((string) $i, 5, '0', STR_PAD_LEFT),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('citizens')->insert($rows);
    }
}
