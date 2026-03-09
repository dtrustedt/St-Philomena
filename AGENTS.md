# Project guidance for St. Philomena School Management System

## Mission
This repository is for the St. Philomena Catholic Hospital Benin City public website and school management system for the School of Midwifery and College of Nursing Sciences.

Keep the system:
- PHP-first
- Laravel + Blade + Bootstrap
- server-rendered
- easy to host on cPanel/shared hosting
- focused on real institutional workflows (not demo-only scaffolding)

## Non-negotiable business rules
- Do not rebuild from scratch; extend the existing codebase carefully.
- Preserve working features unless refactor is necessary.
- Tuition/payment management is core and must remain fully supported.
- Results management is core (entry, moderation workflow, student viewing/printing).
- Nursing default duration: 4 years.
- Midwifery default duration: 4 years.
- Academic session structure: 3 terms per session.
- Standard track: 4 years / 12 terms.
- Advanced-standing track: final 2 years / 6 terms.
- Cross-qualification advanced entry:
  - Midwifery completed -> Nursing final 2 years.
  - Nursing completed -> Midwifery final 2 years.
- Track rules must propagate to admissions, tuition, progression, course registration, results, transcript logic, dashboards, and reports.
- Present ownership as Catholic Archdiocese of Benin City-owned (never government-owned).

## Architecture guardrails
- Keep Laravel framework.
- Keep Blade templates (no React/Vue rewrites).
- Prefer service classes, policies, form requests, migrations, seeders, and tests.
- Keep UI professional/institution-grade.
- Avoid unnecessary infra dependencies.
- Maintain shared-hosting friendliness.

## Change workflow
For non-trivial work:
1. Inspect current implementation.
2. Perform short gap analysis.
3. Make smallest coherent change set.
4. Update migrations/models/controllers/views/routes/services/tests/seeders as needed.
5. Update README/docs when business rules or workflows change.

## Database and schema rules
- Use Laravel migrations for all schema changes.
- No manual database-only hotfixes.
- Preserve backward compatibility where practical.
- Ensure relationships/indexes remain correct for programme/term/tuition/results logic.
- Seed realistic demo data for standard-entry and advanced-standing students.

## Testing rules
- Run relevant tests after meaningful changes.
- Run `php artisan test` after schema/admissions/results/finance/permission changes.
- If tests fail, fix before concluding.
- Add/update tests for important business-rule changes.

## Documentation rules
- Update README when business rules, modules, setup, duration/track logic, payment flows, or result workflows change.
- Keep docs aligned with code and state assumptions clearly.

## Finance rules
- Application fee alone is insufficient; support tuition and student finance end-to-end.
- Keep invoices, receipts, ledger/statement, reconciliation, outstanding balances, and sponsor-linked payments.
- Finance must be term-aware and programme-track-aware.

## Results rules
- Lecturers/tutors enter only assigned-course results.
- Publication must follow role-based workflow.
- Students see only published results.
- Published results remain locked unless reopened by authorized staff.
- Maintain audit trail for score edits/publication actions.

## Review focus
Prioritize correctness in:
- authorization/RBAC
- payment verification safety
- result publication permissions
- tuition billing by session/year/term
- advanced-standing billing correctness
- 3-term handling
- transcript/result consistency
- applicant-to-student conversion
- file upload validation and data privacy

## Output expectations for changes
Report:
- summary of changes
- files changed
- migrations added/updated
- tests added/updated
- manual post-update steps
