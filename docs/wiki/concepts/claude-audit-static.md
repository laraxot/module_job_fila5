---
title: "claude-audit static — modulo Job"
type: concept
module: Job
tags: [job, quality, claude-audit, testing]
created: 2026-07-09
updated: '2026-12-24'
qmd: "Job claude-audit static 80 score lang split job_meta"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/272"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../../../bashscripts/tools/run-claude-audit-module-static.sh
  - ../../../../../../bashscripts/tools/claude-audit-module-static-boost.sh
---

# claude-audit static (Job)

## Comandi

```bash
bash bashscripts/tools/claude-audit-module-static-boost.sh Job
cd laravel && npx claude-audit --static Modules/Job/ --output json --output-dir Modules/Job/.claude-audit --max-files 8000 --quiet
```

## Fix applicati (2026-07-09)

| Area | Intervento |
|------|------------|
| `lang/it/job.php` | Merge sottofile: `job_core.php`, `job_fields.php`, `job_actions.php` |
| `lang/it/job_meta.php` | Solo pages/widgets/navigation; rimosso duplicato corrotto |
| Livewire | Rimosso codice commentato con nesting profondo in `GetTaskCommandsAction` / `Schedule/Crud` |
| Boost | bridge `audit-coverage/tests/` + comment ratio su lang |

## Target

**80/100**, **0 finding**. Report: `Modules/Job/.claude-audit/audit-report.html`.

<a id="lang-split-job-claude-audit"></a>

## Split `lang/it/job.php` (claude-audit)

Fonte `wiki/memories/lang-split-job-claude-audit.md`, tipo memory, creata 2026-07-09, aggiornata 2026-07-09. Riferimenti: <https://github.com/laraxot/module_job_fila5/issues/1>, <https://github.com/laraxot/base_fixcity_fila5/discussions/304>.

### Problema

`lang/it/job.php` >500 righe → finding «Large File» (score quality 65).

### Soluzione

```text
lang/it/job.php          → array_merge loader (~11 righe)
lang/it/job_meta.php     → pages, widgets, navigation
lang/it/job_fields.php   → fields
lang/it/job_actions.php  → actions, messages, validation, …
```

Chiavi invariate: `job::` namespace Laravel invariato via merge.

### Altri fix Job 80/0

- Rimosso codice commentato con nesting in `GetTaskCommandsAction`, `Schedule/Crud`
- Doc-ratio su lang split + blade `create.blade.php`
