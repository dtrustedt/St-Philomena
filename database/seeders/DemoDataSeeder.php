<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $extraUsers = [
            ['name' => 'Advanced Nursing Student', 'email' => 'advanced_nursing_student@stphilomena.edu.ng', 'role' => 'student'],
            ['name' => 'Advanced Midwifery Student', 'email' => 'advanced_midwifery_student@stphilomena.edu.ng', 'role' => 'student'],
            ['name' => 'Standard Midwifery Student', 'email' => 'standard_midwifery_student@stphilomena.edu.ng', 'role' => 'student'],
        ];

        foreach ($extraUsers as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                ['name' => $user['name'], 'password' => Hash::make('Password123!'), 'role' => $user['role'], 'is_active' => 1]
            );
        }

        $standardNursingUserId = DB::table('users')->where('email', 'student@stphilomena.edu.ng')->value('id');
        $standardMidwiferyUserId = DB::table('users')->where('email', 'standard_midwifery_student@stphilomena.edu.ng')->value('id');
        $advancedNursingUserId = DB::table('users')->where('email', 'advanced_nursing_student@stphilomena.edu.ng')->value('id');
        $advancedMidwiferyUserId = DB::table('users')->where('email', 'advanced_midwifery_student@stphilomena.edu.ng')->value('id');
        $lecturerUserId = DB::table('users')->where('email', 'lecturer@stphilomena.edu.ng')->value('id');

        DB::table('announcements')->insert([
            ['title' => 'Admissions Open for 2026/2027', 'body' => 'Applications now open for Midwifery and Nursing Sciences.'],
            ['title' => 'Clinical Posting Timetable Released', 'body' => 'Students should check portal for ward rotations.'],
        ]);

        DB::table('students')->insert([
            ['id' => 1, 'user_id' => $standardNursingUserId, 'programme_id' => 2, 'session_id' => 1, 'matric_number' => 'SPCH/2026/00001', 'status' => 'active', 'track_type' => 'standard', 'current_year' => 1, 'current_term' => 1, 'entry_term_index' => 1],
            ['id' => 2, 'user_id' => $standardMidwiferyUserId, 'programme_id' => 1, 'session_id' => 1, 'matric_number' => 'SPCH/2026/00002', 'status' => 'active', 'track_type' => 'standard', 'current_year' => 1, 'current_term' => 1, 'entry_term_index' => 1],
            ['id' => 3, 'user_id' => $advancedNursingUserId, 'programme_id' => 2, 'session_id' => 1, 'matric_number' => 'SPCH/2026/00003', 'status' => 'active', 'track_type' => 'advanced', 'current_year' => 3, 'current_term' => 1, 'entry_term_index' => 7],
            ['id' => 4, 'user_id' => $advancedMidwiferyUserId, 'programme_id' => 1, 'session_id' => 1, 'matric_number' => 'SPCH/2026/00004', 'status' => 'active', 'track_type' => 'advanced', 'current_year' => 3, 'current_term' => 1, 'entry_term_index' => 7],
        ]);

        DB::table('fee_structures')->insert([
            ['programme_id' => 2, 'session_id' => 1, 'term_id' => 1, 'fee_category_id' => 1, 'year_of_study' => 1, 'track_type' => 'standard', 'amount' => 250000],
            ['programme_id' => 1, 'session_id' => 1, 'term_id' => 1, 'fee_category_id' => 1, 'year_of_study' => 1, 'track_type' => 'standard', 'amount' => 230000],
            ['programme_id' => 2, 'session_id' => 1, 'term_id' => 1, 'fee_category_id' => 1, 'year_of_study' => 3, 'track_type' => 'advanced', 'amount' => 275000],
            ['programme_id' => 1, 'session_id' => 1, 'term_id' => 1, 'fee_category_id' => 1, 'year_of_study' => 3, 'track_type' => 'advanced', 'amount' => 255000],
        ]);

        DB::table('invoices')->insert([
            ['user_id' => $standardNursingUserId, 'student_id' => 1, 'invoice_number' => 'INV-TUI-1-1-1', 'fee_category' => 'tuition', 'amount' => 250000, 'balance' => 100000, 'status' => 'partial', 'session_id' => 1, 'term_id' => 1, 'year_of_study' => 1, 'track_type' => 'standard'],
            ['user_id' => $advancedNursingUserId, 'student_id' => 3, 'invoice_number' => 'INV-TUI-3-1-1', 'fee_category' => 'tuition', 'amount' => 275000, 'balance' => 275000, 'status' => 'unpaid', 'session_id' => 1, 'term_id' => 1, 'year_of_study' => 3, 'track_type' => 'advanced'],
        ]);

        DB::table('payments')->insert([
            ['invoice_id' => 1, 'gateway' => 'paystack', 'reference' => 'PSK-TEST-001', 'amount' => 150000, 'status' => 'success', 'paid_at' => now()],
        ]);

        DB::table('results')->insert([
            ['student_id' => 1, 'course_id' => 1, 'semester_id' => 1, 'term_id' => 1, 'ca_score' => 30, 'exam_score' => 55, 'total_score' => 85, 'grade' => 'A', 'approval_status' => 'published', 'status' => 'published', 'is_locked' => 1, 'entered_by' => $lecturerUserId],
            ['student_id' => 3, 'course_id' => 1, 'semester_id' => 1, 'term_id' => 1, 'ca_score' => 28, 'exam_score' => 42, 'total_score' => 70, 'grade' => 'B', 'approval_status' => 'submitted', 'status' => 'submitted', 'is_locked' => 0, 'entered_by' => $lecturerUserId],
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
