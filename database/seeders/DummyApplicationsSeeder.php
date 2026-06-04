<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DummyApplicationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('applications')->insert([
            
            [
                'citizen_id' => 1,
                'state_id' => 4,
                'district_id' => 1,
                'block_id' => 1,
                'gp_id' => 1,
                'title' => 'Road Repair Issue',
                'reference_no' => 'APP00001',
                'category_id' => 1,
                'department_id' => 2,
                'description' => 'Road damaged due to rain.',
                'document_path' => 'docs/road1.jpg',
                'priority' => 'high',
                'status' => 'submitted',
                'assigned_to' => 5,
                'submitted_at' => Carbon::now(),
                'resolved_at' => null,
                'remarks' => null,
            ],

            [
                'citizen_id' => 2,
                'state_id' => 4,
                'district_id' => 1,
                'block_id' => 1,
                'gp_id' => 1,
                'title' => 'Water Supply Problem',
                'reference_no' => 'APP00002',
                'category_id' => 2,
                'department_id' => 3,
                'description' => 'No water supply for 3 days.',
                'document_path' => 'docs/water.jpg',
                'priority' => 'medium',
                'status' => 'submitted',
                'assigned_to' => 5,
                'submitted_at' => Carbon::now()->subDays(2),
                'resolved_at' => null,
                'remarks' => 'Work started',
            ],

            [
                'citizen_id' => 3,
                'state_id' => 4,
                'district_id' => 1,
                'block_id' => 1,
                'gp_id' => 1,
                'title' => 'Street Light Not Working',
                'reference_no' => 'APP00003',
                'category_id' => 1,
                'department_id' => 2,
                'description' => 'Light pole near house is off.',
                'document_path' => null,
                'priority' => 'low',
                'status' => 'submitted',
                'assigned_to' => 5,
                'submitted_at' => Carbon::now()->subDays(5),
                'resolved_at' => null,
                'remarks' => 'Fixed successfully',
            ],

            [
                'citizen_id' => 4,
                'state_id' => 4,
                'district_id' => 1,
                'block_id' => 1,
                'gp_id' => 1,
                'title' => 'Garbage Collection Delay',
                'reference_no' => 'APP00004',
                'category_id' => 3,
                'department_id' => 4,
                'description' => 'Garbage not collected regularly.',
                'document_path' => 'docs/garbage.jpg',
                'priority' => 'medium',
                'status' => 'submitted',
                'assigned_to' => 5,
                'submitted_at' => Carbon::now(),
                'resolved_at' => null,
                'remarks' => null,
            ],

        ]);
    }
}
