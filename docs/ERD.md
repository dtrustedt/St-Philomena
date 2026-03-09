```mermaid
erDiagram
  users ||--o{ applicants : has
  applicants ||--o{ applications : submits
  applications ||--o| admissions : decision
  applications ||--o| invoices : billed
  users ||--o{ students : owns
  students ||--o{ results : has
  programmes ||--o{ courses : includes
  students ||--o{ clinical_postings : assigned
  competencies ||--o{ student_competencies : tracked
  invoices ||--o{ payments : receives
  hostels ||--o{ rooms : has
  rooms ||--o{ hostel_allocations : allocates
  books ||--o{ book_loans : loaned
```
