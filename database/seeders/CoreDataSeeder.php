<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoreDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('schools')->upsert([
            ['id' => 1, 'name' => 'School of Midwifery', 'slug' => 'school-of-midwifery', 'description' => 'Legacy Catholic midwifery training school.'],
            ['id' => 2, 'name' => 'College of Nursing Sciences', 'slug' => 'college-of-nursing-sciences', 'description' => 'Professional nursing science institution.'],
        ], ['id'], ['name', 'slug', 'description']);

        DB::table('levels')->upsert([
            ['id' => 1, 'name' => 'Year 1', 'rank' => 1],
            ['id' => 2, 'name' => 'Year 2', 'rank' => 2],
            ['id' => 3, 'name' => 'Year 3', 'rank' => 3],
            ['id' => 4, 'name' => 'Year 4', 'rank' => 4],
        ], ['id'], ['name', 'rank']);

        DB::table('programmes')->upsert([
            ['id' => 1, 'school_id' => 1, 'name' => 'Basic Midwifery', 'code' => 'MID-BSC', 'duration_years' => 4, 'terms_per_session' => 3, 'full_duration_terms' => 12, 'advanced_duration_terms' => 6, 'is_active' => 1, 'admission_requirements' => json_encode(['english','mathematics','biology','physics','chemistry'])],
            ['id' => 2, 'school_id' => 2, 'name' => 'Nursing Sciences', 'code' => 'NUR-RN', 'duration_years' => 4, 'terms_per_session' => 3, 'full_duration_terms' => 12, 'advanced_duration_terms' => 6, 'is_active' => 1, 'admission_requirements' => json_encode(['english','mathematics','biology','physics','chemistry'])],
        ], ['id'], ['school_id','name','code','duration_years','terms_per_session','full_duration_terms','advanced_duration_terms','is_active','admission_requirements']);

        DB::table('sessions')->upsert([
            ['id' => 1, 'name' => '2026/2027', 'starts_at' => '2026-09-01', 'ends_at' => '2027-08-31', 'is_active' => 1],
        ], ['id'], ['name', 'starts_at', 'ends_at', 'is_active']);

        DB::table('semesters')->upsert([
            ['id' => 1, 'session_id' => 1, 'name' => 'Academic Cycle', 'starts_at' => '2026-09-01', 'ends_at' => '2027-08-31'],
        ], ['id'], ['session_id', 'name', 'starts_at', 'ends_at']);

        DB::table('terms')->upsert([
            ['id' => 1, 'session_id' => 1, 'name' => 'First Term', 'term_number' => 1, 'starts_at' => '2026-09-01', 'ends_at' => '2026-12-15', 'is_active' => 1],
            ['id' => 2, 'session_id' => 1, 'name' => 'Second Term', 'term_number' => 2, 'starts_at' => '2027-01-10', 'ends_at' => '2027-04-15', 'is_active' => 0],
            ['id' => 3, 'session_id' => 1, 'name' => 'Third Term', 'term_number' => 3, 'starts_at' => '2027-05-01', 'ends_at' => '2027-08-31', 'is_active' => 0],
        ], ['id'], ['session_id', 'name', 'term_number', 'starts_at', 'ends_at', 'is_active']);

        DB::table('courses')->upsert([
            ['id' => 1, 'programme_id' => 2, 'level_id' => 1, 'code' => 'NUR101', 'title' => 'Fundamentals of Nursing Practice', 'credit_unit' => 3],
            ['id' => 2, 'programme_id' => 1, 'level_id' => 1, 'code' => 'MID101', 'title' => 'Foundations of Midwifery Care', 'credit_unit' => 3],
        ], ['id'], ['programme_id', 'level_id', 'code', 'title', 'credit_unit']);

        DB::table('fee_categories')->upsert([
            ['id' => 1, 'name' => 'Tuition', 'code' => 'tuition'],
            ['id' => 2, 'name' => 'Acceptance Fee', 'code' => 'acceptance_fee'],
            ['id' => 3, 'name' => 'Application Fee', 'code' => 'application_fee'],
        ], ['id'], ['name', 'code']);

        Page::upsert([
            ['title' => 'Home', 'slug' => 'home', 'content' => 'Welcome to St. Philomena Catholic Hospital, founded 1941, 23 Dawson Road Benin City.'],
            ['title' => 'About', 'slug' => 'about', 'content' => 'A private Catholic healthcare and academic institution committed to healing, mercy and excellence.'],
            ['title' => 'Hospital Services', 'slug' => 'hospital-services', 'content' => 'General Medicine, Surgery, Paediatrics, Emergency, Obstetrics and Gynaecology, and more.'],
            ['title' => 'School of Midwifery', 'slug' => 'school-of-midwifery', 'content' => 'Historic midwifery legacy founded by Catholic missionaries.'],
            ['title' => 'College of Nursing Sciences', 'slug' => 'college-of-nursing-sciences', 'content' => 'Contemporary nursing education for Nigeria and beyond.'],
            ['title' => 'Admissions', 'slug' => 'admissions', 'content' => 'Apply online with integrated payment and status tracking.'],
            ['title' => 'Contact', 'slug' => 'contact', 'content' => '23 Dawson Road, off Akpakpava Road, Benin City, Edo State, 300271, Nigeria.'],
        ], ['slug'], ['title', 'content']);

        DB::table('settings')->upsert([
            ['key' => 'social.linkedin', 'value' => 'https://ng.linkedin.com/company/spchbenin'],
            ['key' => 'social.instagram', 'value' => 'https://www.instagram.com/explore/locations/826014150/st-philomena-catholic-hospital-dawson-rd-benin-city-edo-state/?hl=en'],
            ['key' => 'social.facebook', 'value' => 'https://www.facebook.com/stphilomenacatholichospitalbenincity/'],
            ['key' => 'ownership.statement', 'value' => 'Catholic Archdiocese of Benin City-owned private institution.'],
        ], ['key'], ['value']);
    }
}
