<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoreDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('schools')->insert([
            ['name' => 'School of Midwifery', 'slug' => 'school-of-midwifery', 'description' => 'Legacy Catholic midwifery training school.'],
            ['name' => 'College of Nursing Sciences', 'slug' => 'college-of-nursing-sciences', 'description' => 'Professional nursing science institution.'],
        ]);

        DB::table('programmes')->insert([
            ['school_id' => 1, 'name' => 'Basic Midwifery', 'code' => 'MID-BSC', 'duration_years' => 4, 'terms_per_session' => 3, 'full_duration_terms' => 12, 'advanced_duration_terms' => 6, 'is_active' => 1, 'admission_requirements' => json_encode(['english','mathematics','biology','physics','chemistry'])],
            ['school_id' => 2, 'name' => 'Nursing Sciences', 'code' => 'NUR-RN', 'duration_years' => 4, 'terms_per_session' => 3, 'full_duration_terms' => 12, 'advanced_duration_terms' => 6, 'is_active' => 1, 'admission_requirements' => json_encode(['english','mathematics','biology','physics','chemistry'])],
        ]);

        DB::table('sessions')->insert([
            ['id' => 1, 'name' => '2026/2027', 'starts_at' => '2026-09-01', 'ends_at' => '2027-08-31', 'is_active' => 1],
        ]);

        DB::table('terms')->insert([
            ['session_id' => 1, 'name' => 'First Term', 'term_number' => 1, 'starts_at' => '2026-09-01', 'ends_at' => '2026-12-15', 'is_active' => 1],
            ['session_id' => 1, 'name' => 'Second Term', 'term_number' => 2, 'starts_at' => '2027-01-10', 'ends_at' => '2027-04-15', 'is_active' => 0],
            ['session_id' => 1, 'name' => 'Third Term', 'term_number' => 3, 'starts_at' => '2027-05-01', 'ends_at' => '2027-08-31', 'is_active' => 0],
        ]);

        DB::table('fee_categories')->insert([
            ['id' => 1, 'name' => 'Tuition', 'code' => 'tuition'],
            ['id' => 2, 'name' => 'Acceptance Fee', 'code' => 'acceptance_fee'],
            ['id' => 3, 'name' => 'Application Fee', 'code' => 'application_fee'],
        ]);

        Page::insert([
            ['title' => 'Home', 'slug' => 'home', 'content' => 'Welcome to St. Philomena Catholic Hospital, founded 1941, 23 Dawson Road Benin City.'],
            ['title' => 'About', 'slug' => 'about', 'content' => 'A private Catholic healthcare and academic institution committed to healing, mercy and excellence.'],
            ['title' => 'Hospital Services', 'slug' => 'hospital-services', 'content' => 'General Medicine, Surgery, Paediatrics, Emergency, Obstetrics and Gynaecology, and more.'],
            ['title' => 'School of Midwifery', 'slug' => 'school-of-midwifery', 'content' => 'Historic midwifery legacy founded by Catholic missionaries.'],
            ['title' => 'College of Nursing Sciences', 'slug' => 'college-of-nursing-sciences', 'content' => 'Contemporary nursing education for Nigeria and beyond.'],
            ['title' => 'Admissions', 'slug' => 'admissions', 'content' => 'Apply online with integrated payment and status tracking.'],
            ['title' => 'Contact', 'slug' => 'contact', 'content' => '23 Dawson Road, off Akpakpava Road, Benin City, Edo State, 300271, Nigeria.'],
        ]);

        DB::table('settings')->insert([
            ['key' => 'social.linkedin', 'value' => 'https://ng.linkedin.com/company/spchbenin'],
            ['key' => 'social.instagram', 'value' => 'https://www.instagram.com/explore/locations/826014150/st-philomena-catholic-hospital-dawson-rd-benin-city-edo-state/?hl=en'],
            ['key' => 'social.facebook', 'value' => 'https://www.facebook.com/stphilomenacatholichospitalbenincity/'],
        ]);
    }
}
