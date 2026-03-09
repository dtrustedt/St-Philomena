<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('terms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('term_number');
            $table->date('starts_at');
            $table->date('ends_at');
            $table->boolean('is_active')->default(false);
            $table->timestamps();
            $table->unique(['session_id', 'term_number']);
        });

        Schema::table('programmes', function (Blueprint $table) {
            $table->unsignedTinyInteger('terms_per_session')->default(3)->after('duration_years');
            $table->unsignedSmallInteger('full_duration_terms')->default(12)->after('terms_per_session');
            $table->unsignedSmallInteger('advanced_duration_terms')->default(6)->after('full_duration_terms');
        });

        Schema::table('applicants', function (Blueprint $table) {
            $table->string('prior_qualification_type')->default('none')->after('lga');
            $table->json('prior_qualification_metadata')->nullable()->after('prior_qualification_type');
        });

        Schema::create('applicant_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained()->cascadeOnDelete();
            $table->string('document_type');
            $table->string('file_path');
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->string('application_path')->default('standard')->after('status');
            $table->text('supporting_remarks')->nullable()->after('remarks');
        });

        Schema::table('admissions', function (Blueprint $table) {
            $table->string('approved_track')->default('standard')->after('status');
            $table->unsignedTinyInteger('entry_year')->default(1)->after('approved_track');
            $table->unsignedTinyInteger('entry_term')->default(1)->after('entry_year');
            $table->unsignedSmallInteger('exempted_terms_count')->default(0)->after('entry_term');
            $table->string('expected_graduation_session')->nullable()->after('exempted_terms_count');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->string('track_type')->default('standard')->after('status');
            $table->unsignedTinyInteger('current_year')->default(1)->after('track_type');
            $table->unsignedTinyInteger('current_term')->default(1)->after('current_year');
            $table->string('expected_graduation_session')->nullable()->after('current_term');
            $table->unsignedSmallInteger('entry_term_index')->default(1)->after('expected_graduation_session');
        });

        Schema::create('fee_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('programme_id')->constrained()->cascadeOnDelete();
            $table->foreignId('session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('term_id')->constrained('terms')->cascadeOnDelete();
            $table->foreignId('fee_category_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('year_of_study');
            $table->string('track_type')->default('standard');
            $table->decimal('amount', 12, 2);
            $table->timestamps();
            $table->index(['programme_id', 'session_id', 'term_id', 'year_of_study', 'track_type'], 'fee_structures_lookup_idx');
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->foreignId('session_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('term_id')->nullable()->constrained('terms')->nullOnDelete();
            $table->unsignedTinyInteger('year_of_study')->nullable();
            $table->string('track_type')->nullable();
        });

        Schema::create('manual_payment_proofs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('submitted_by')->constrained('users')->cascadeOnDelete();
            $table->string('proof_path');
            $table->string('status')->default('pending');
            $table->text('review_note')->nullable();
            $table->timestamps();
        });

        Schema::table('results', function (Blueprint $table) {
            $table->foreignId('term_id')->nullable()->constrained('terms')->nullOnDelete();
            $table->string('status')->default('draft')->after('approval_status');
            $table->boolean('is_locked')->default(false)->after('status');
            $table->foreignId('entered_by')->nullable()->constrained('users')->nullOnDelete();
        });

        Schema::create('result_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('result_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reviewed_by')->constrained('users')->cascadeOnDelete();
            $table->string('stage');
            $table->string('status');
            $table->text('comment')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('result_approvals');

        Schema::table('results', function (Blueprint $table) {
            $table->dropConstrainedForeignId('entered_by');
            $table->dropConstrainedForeignId('term_id');
            $table->dropColumn(['status', 'is_locked']);
        });

        Schema::dropIfExists('manual_payment_proofs');

        Schema::table('invoices', function (Blueprint $table) {
            $table->dropConstrainedForeignId('session_id');
            $table->dropConstrainedForeignId('term_id');
            $table->dropColumn(['year_of_study', 'track_type']);
        });

        Schema::dropIfExists('fee_structures');

        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['track_type', 'current_year', 'current_term', 'expected_graduation_session', 'entry_term_index']);
        });

        Schema::table('admissions', function (Blueprint $table) {
            $table->dropColumn(['approved_track', 'entry_year', 'entry_term', 'exempted_terms_count', 'expected_graduation_session']);
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['application_path', 'supporting_remarks']);
        });

        Schema::dropIfExists('applicant_documents');

        Schema::table('applicants', function (Blueprint $table) {
            $table->dropColumn(['prior_qualification_type', 'prior_qualification_metadata']);
        });

        Schema::table('programmes', function (Blueprint $table) {
            $table->dropColumn(['terms_per_session', 'full_duration_terms', 'advanced_duration_terms']);
        });

        Schema::dropIfExists('terms');
    }
};
