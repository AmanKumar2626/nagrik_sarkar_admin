<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            DB::table('categories')->insert([

            ['name' => 'Road & Transport Issues', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Water Supply', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Electricity / Power Supply', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Sanitation & Waste Management', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Drainage / Sewer Problems', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Health & Hospital Issues', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Public Distribution System (Ration)', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Aadhar / UIDAI Issues', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Income/Caste Certificate Delay', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Pension Related Problems', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Education & School Issues', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Scholarship Issues', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Corruption / Bribery Complaint', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Police / Law & Order Issues', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Women Safety / Harassment', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Land & Revenue Issues', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Municipal Service Request', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Railway Related Issues', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Public Transport / Bus Complaints', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Employment Exchange Issues', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Social Welfare Scheme Problems', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Banking Problems', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Gas Connection / LPG Issues', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Environmental Issues', 'created_at'=>now(),'updated_at'=>now()],

            // Additional Useful Categories
            ['name' => 'Cyber Crime / Online Fraud', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Mobile Network / Internet Issues', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Housing / PMAY Issues', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Road Damage / Potholes', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Garbage Collection Problem', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Street Light Not Working', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Encroachment Complaint', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Illegal Construction', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Noise Pollution Complaint', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Water Logging / Flooding', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Birth/Death Certificate Issue', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Property Tax Issues', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Business License Issue', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Traffic Violation Complaint', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Public Nuisance Complaint', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Senior Citizen Support', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Disability Support Issues', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Child Welfare Concern', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Other', 'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
