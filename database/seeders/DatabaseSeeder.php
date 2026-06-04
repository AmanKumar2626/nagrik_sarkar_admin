<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    // User::factory(10)->create();

        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => 'Pass@123'
        ]);

        $this->call([
            CategorySeeder::class,
            DepartmentSeeder::class,
            IndianStatesSeeder::class,
            BiharDistrictsSeeder::class,
            BiharBlocksSeeder::class,
            BiharGramPanchayatSeeder::class,
            RoleSeeder::class, 
            CitizensSeeder::class,
            AdminUsersSeeder::class,
            DummyApplicationsSeeder::class
        ]);
    }
}
