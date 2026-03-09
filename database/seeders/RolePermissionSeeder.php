<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'super_admin','ict_administrator','web_cms_manager','admissions_officer','registrar','principal',
            'bursary_accountant','librarian','hostel_officer','clinical_coordinator','hod','lecturer',
            'exam_officer','records_officer','student','applicant','parent_sponsor','alumni'
        ];

        foreach ($roles as $role) {
            User::updateOrCreate(
                ['email' => $role.'@stphilomena.edu.ng'],
                ['name' => ucwords(str_replace('_', ' ', $role)), 'password' => Hash::make('Password123!'), 'role' => $role]
            );
        }
    }
}
