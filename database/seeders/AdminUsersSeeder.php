<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
   

        // STATE ADMIN
        $state = User::create([
            'name' => 'State Admin',
            'email' => 'stateadmin@mail.com',
            'password' => '123456',
            'state_id' => 1,
        ]);
        $state->assignRole('state');


        // DISTRICT ADMIN
        $district = User::create([
            'name' => 'District Admin',
            'email' => 'districtadmin@mail.com',
            'password' => '123456',
            'state_id' => 1,
            'district_id' => 1,
        ]);
        $district->assignRole('district');


        // BLOCK ADMIN
        $block = User::create([
            'name' => 'Block Admin',
            'email' => 'blockadmin@mail.com',
            'password' => '123456',
            'state_id' => 1,
            'district_id' => 1,
            'block_id' => 1,
        ]);
        $block->assignRole('block');


        // GP ADMIN
        $gp = User::create([
            'name' => 'GP Admin',
            'email' => 'gpadmin@mail.com',
            'password' => '123456',
            'state_id' => 1,
            'district_id' => 1,
            'block_id' => 1,
            'gram_id' => 1,
        ]);
        $gp->assignRole('gp');
    }
}
