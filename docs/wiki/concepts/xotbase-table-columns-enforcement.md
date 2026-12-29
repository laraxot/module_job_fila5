---
qmd: "xotbase table columns enforcement"
issues: []
discussions: []
title: "XotBaseResourceTable Columns Enforcement — Job Module"
type: concept
sources: []
confidence: high
created: 2026-05-07
updated: '2026-12-24'
tags: [xotbase, filament, tables, enforcement]
related:
  - phpstan-casi-del-modulo.md
  - ../../../../../../docs/wiki/concepts/xotbase-table-columns-enforcement.md
---

# Job Module: XotBaseResourceTable Columns

9 Table files populated with columns from job/queue models.

Resources: Export, FailedImportRow, FailedJob, Import, JobBatch, JobManager, Job, JobsWaiting, Schedule

Reference implementation: `FailedJobsTable.php` with `id`, `connection`, `queue`, `failed_at` — all Job Table files follow this pattern.

<a id="resource-table-columns"></a>

## Resource table columns

Fonte `wiki/resource-table-columns.md`, tipo note, creata 2026-09-26, aggiornata 2026-09-26.

### BMAD story and evidence

As an administrator I need identifiable records and operational state without oversized technical columns. Acceptance: string-keyed `array<string, Column>`, fields backed by models and migrations (or Sushi schemas), sortable dates, optional technical details.

Imports/exports use file_name and row counts; waiting jobs use queue and attempts; failed imports expose validation_error; schedules expose command/expression/status. Jobs available_at and reserved_at are UNIX integer timestamps.

Sources: `app/Models`, `database/migrations`, existing resource `Pages/List*.php` and `Tables/*Table.php`. QMD query attempted before editing: unavailable because better-sqlite3 ABI 127 differs from Node ABI 147; direct source inspection used.
