<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('announcements')->insert([
            ['title' => 'Admissions Open for 2026/2027', 'body' => 'Applications now open for Midwifery and Nursing Sciences.'],
            ['title' => 'Clinical Posting Timetable Released', 'body' => 'Students should check portal for ward rotations.'],
        ]);

        DB::table('clinical_units')->insert([
            ['name' => 'Labour Ward', 'type' => 'ward'],
            ['name' => 'Antenatal Clinic', 'type' => 'clinic'],
            ['name' => 'Paediatric Ward', 'type' => 'ward'],
        ]);

        DB::table('hostels')->insert([
            ['name' => 'St. Luke Hostel'],
            ['name' => 'Our Lady Hostel'],
        ]);

        DB::table('books')->insert([
            ['title' => 'Midwifery: A Practical Guide', 'author' => 'N. Okafor'],
            ['title' => 'Clinical Nursing Skills', 'author' => 'E. Asemota'],
        ]);
    }
}
