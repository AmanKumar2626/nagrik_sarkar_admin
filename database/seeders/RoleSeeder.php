<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        Role::create(['name' => 'state']);
        Role::create(['name' => 'district']);
        Role::create(['name' => 'block']);
        Role::create(['name' => 'gp']);
        Role::create(['name' => 'citizen']);
        Role::create(['name' => 'admin']);
    }
}