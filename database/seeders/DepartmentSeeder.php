<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                DB::table('departments')->insert([
            ['name' => 'Public Works Department (PWD)', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Municipal Corporation / Nagar Nigam', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Electricity Board / Energy Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Water Supply & Sanitation Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Urban Development Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Rural Development Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Panchayati Raj Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Health & Family Welfare Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Food & Civil Supplies Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Education Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Social Welfare Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Transport Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Road Transport Office (RTO)', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Revenue Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Police Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Women & Child Development Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Forest & Environment Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Labour Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Agriculture Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Fisheries & Animal Husbandry', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Banking / RBI / Nationalised Banks', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'UIDAI – Aadhaar', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'LIC / Insurance Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Postal Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Gas Agencies (Bharat Gas / HP Gas / Indane)', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Railways – Indian Railways Service', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'District Administration / Collector Office', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Tehsil / Taluka Office', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Election Commission', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Consumer Affairs Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Anti-Corruption Bureau', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Lokayukta / Vigilance Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'IT & e-Governance Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Telecom / BSNL / Mobile Network Issues', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Cyber Crime Cell', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Digital Services / CSC Center', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Housing Board / Urban Housing Authority', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Slum Development Authority', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Smart City Mission Office', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Public Infrastructure Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Irrigation Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Soil Conservation Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Cooperative Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Dairy Development Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Fire Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Disaster Management Authority', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Pollution Control Board', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Ground Water Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Minority Welfare Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Tribal Welfare Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Senior Citizen Welfare', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Disability Welfare Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Youth Affairs & Sports Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Skill Development Mission', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'MSME / Industry Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Startup & Innovation Cell', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Commercial Tax / GST Department', 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Other', 'created_at'=>now(),'updated_at'=>now()],
               ]);
    }
}
