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

        DB::table('announcements')->upsert([
            ['id' => 1, 'title' => 'Admissions Open for 2026/2027', 'body' => 'Applications now open for Midwifery and Nursing Sciences.'],
            ['id' => 2, 'title' => 'Clinical Posting Timetable Released', 'body' => 'Students should check portal for ward rotations.'],
        ], ['id'], ['title', 'body']);

        DB::table('students')->upsert([
            ['id' => 1, 'user_id' => $standardNursingUserId, 'programme_id' => 2, 'session_id' => 1, 'matric_number' => 'SPCH/2026/00001', 'status' => 'active', 'track_type' => 'standard', 'current_year' => 1, 'current_term' => 1, 'entry_term_index' => 1],
            ['id' => 2, 'user_id' => $standardMidwiferyUserId, 'programme_id' => 1, 'session_id' => 1, 'matric_number' => 'SPCH/2026/00002', 'status' => 'active', 'track_type' => 'standard', 'current_year' => 1, 'current_term' => 1, 'entry_term_index' => 1],
            ['id' => 3, 'user_id' => $advancedNursingUserId, 'programme_id' => 2, 'session_id' => 1, 'matric_number' => 'SPCH/2026/00003', 'status' => 'active', 'track_type' => 'advanced', 'current_year' => 3, 'current_term' => 1, 'entry_term_index' => 7],
            ['id' => 4, 'user_id' => $advancedMidwiferyUserId, 'programme_id' => 1, 'session_id' => 1, 'matric_number' => 'SPCH/2026/00004', 'status' => 'active', 'track_type' => 'advanced', 'current_year' => 3, 'current_term' => 1, 'entry_term_index' => 7],
        ], ['id'], ['user_id','programme_id','session_id','matric_number','status','track_type','current_year','current_term','entry_term_index']);

        DB::table('course_assignments')->upsert([
            ['course_id' => 1, 'staff_id' => $lecturerUserId, 'session_id' => 1, 'term_id' => 1],
        ], ['course_id', 'staff_id', 'session_id', 'term_id'], []);

        DB::table('fee_structures')->upsert([
            ['id' => 1, 'programme_id' => 2, 'session_id' => 1, 'term_id' => 1, 'fee_category_id' => 1, 'year_of_study' => 1, 'track_type' => 'standard', 'amount' => 250000],
            ['id' => 2, 'programme_id' => 1, 'session_id' => 1, 'term_id' => 1, 'fee_category_id' => 1, 'year_of_study' => 1, 'track_type' => 'standard', 'amount' => 230000],
            ['id' => 3, 'programme_id' => 2, 'session_id' => 1, 'term_id' => 1, 'fee_category_id' => 1, 'year_of_study' => 3, 'track_type' => 'advanced', 'amount' => 275000],
            ['id' => 4, 'programme_id' => 1, 'session_id' => 1, 'term_id' => 1, 'fee_category_id' => 1, 'year_of_study' => 3, 'track_type' => 'advanced', 'amount' => 255000],
        ], ['id'], ['programme_id','session_id','term_id','fee_category_id','year_of_study','track_type','amount']);

        DB::table('invoices')->upsert([
            ['id' => 1, 'user_id' => $standardNursingUserId, 'student_id' => 1, 'invoice_number' => 'INV-TUI-1-1-1', 'fee_category' => 'tuition', 'amount' => 250000, 'balance' => 100000, 'status' => 'partial', 'session_id' => 1, 'term_id' => 1, 'year_of_study' => 1, 'track_type' => 'standard'],
            ['id' => 2, 'user_id' => $advancedNursingUserId, 'student_id' => 3, 'invoice_number' => 'INV-TUI-3-1-1', 'fee_category' => 'tuition', 'amount' => 275000, 'balance' => 275000, 'status' => 'unpaid', 'session_id' => 1, 'term_id' => 1, 'year_of_study' => 3, 'track_type' => 'advanced'],
        ], ['id'], ['user_id','student_id','invoice_number','fee_category','amount','balance','status','session_id','term_id','year_of_study','track_type']);

        DB::table('payments')->upsert([
            ['id' => 1, 'invoice_id' => 1, 'gateway' => 'paystack', 'reference' => 'PSK-TEST-001', 'amount' => 150000, 'status' => 'success', 'paid_at' => now()],
        ], ['id'], ['invoice_id','gateway','reference','amount','status','paid_at']);

        DB::table('results')->upsert([
            ['id' => 1, 'student_id' => 1, 'course_id' => 1, 'semester_id' => 1, 'term_id' => 1, 'ca_score' => 30, 'exam_score' => 55, 'total_score' => 85, 'grade' => 'A', 'approval_status' => 'published', 'status' => 'published', 'is_locked' => 1, 'entered_by' => $lecturerUserId],
            ['id' => 2, 'student_id' => 3, 'course_id' => 1, 'semester_id' => 1, 'term_id' => 1, 'ca_score' => 28, 'exam_score' => 42, 'total_score' => 70, 'grade' => 'B', 'approval_status' => 'submitted', 'status' => 'submitted', 'is_locked' => 0, 'entered_by' => $lecturerUserId],
        ], ['id'], ['student_id','course_id','semester_id','term_id','ca_score','exam_score','total_score','grade','approval_status','status','is_locked','entered_by']);

        DB::table('clinical_units')->upsert([
            ['id' => 1, 'name' => 'Labour Ward', 'type' => 'ward'],
            ['id' => 2, 'name' => 'Antenatal Clinic', 'type' => 'clinic'],
            ['id' => 3, 'name' => 'Paediatric Ward', 'type' => 'ward'],
        ], ['id'], ['name', 'type']);

        DB::table('hostels')->upsert([
            ['id' => 1, 'name' => 'St. Luke Hostel'],
            ['id' => 2, 'name' => 'Our Lady Hostel'],
        ], ['id'], ['name']);

        DB::table('books')->upsert([
            ['id' => 1, 'title' => 'Midwifery: A Practical Guide', 'author' => 'N. Okafor'],
            ['id' => 2, 'title' => 'Clinical Nursing Skills', 'author' => 'E. Asemota'],
        ], ['id'], ['title', 'author']);
    }
}
