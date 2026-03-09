```mermaid
erDiagram
  users ||--o{ applicants : has
  applicants ||--o{ applicant_documents : uploads
  applicants ||--o{ applications : submits
  applications ||--o| admissions : decision
  sessions ||--o{ terms : includes
  programmes ||--o{ fee_structures : defines
  terms ||--o{ fee_structures : prices
  users ||--o{ students : owns
  students ||--o{ invoices : billed
  invoices ||--o{ payments : receives
  invoices ||--o{ manual_payment_proofs : proof
  students ||--o{ results : has
  results ||--o{ result_approvals : reviewed
  programmes ||--o{ courses : offers
  students ||--o{ clinical_postings : assigned
```
