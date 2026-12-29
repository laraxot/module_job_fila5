---
created: 2026-11-19
title: "ECC audit operativo — Job"
type: ecc-audit
status: review
updated: '2026-12-24'
module: Job
qmd: "ECC audit Job verification security testing laravel checklist security-review clean-code verification-loop inventario misurato finding scheduler policy"
related:
  - ../bmad/audits/job-audit.md
  - ../bmad/audit.md
---

# ECC audit operativo — Job

## Contratto PTVX

ECC non sostituisce AGENTS.md/BMAD. Ogni finding: story BMAD, lock, fix causa,
PHPStan + Pest, aggiornamento docs/QMD.

## Checklist

- [ ] `clean-code`: DRY/KISS, Actions su Services, niente wrapper inutili
- [ ] `security-review`: policy, mass assignment, export, log, privacy, tenant
- [ ] `laravel-verification`: route, config, migration additive, container
- [ ] `verification-loop`: PHPStan level max + Pest mirato
- [ ] `tdd-workflow`: regressione sui finding P0
- [ ] `documentation-sync`: story + indici + qmd
- [ ] `context-engineering`: QMD/graphify prima; registrare il perché dopo

## Input misurato (2026-11-16)
ECC non sostituisce `AGENTS.md`/BMAD. Ogni finding: story BMAD, lock, fix alla causa,
PHPStan + Pest, aggiornamento docs/QMD. Dettaglio: [audit profondo](../audits/job-audit.md).

## Checklist (stato misurato 2026-11-16)

| Skill ECC | Stato | Evidenza |
|---|---|---|
| `clean-code` | **aperto** | Service morto e duplicati flat rimossi il 2026-12-23 (#1286); restano junk `.aaa`/`.pid`/`.backup`, `Config/` vs `config/` |
| `security-review` | **P0-1 chiuso; resta P0-2 + P1** | E1: deny-default + JobResource senza create; Livewire Status allowlist; scheduler D-2 e widget guard aperti |
| `laravel-verification` | **aperto** | scheduler non cablato (`JobServiceProvider.php:38,48-66`); `ExecuteTaskAction.php:18` stub |
| `verification-loop` | PHPStan: 0 errori — Pest: parziale (17 pass su `JobStatusAuthorizationTest`) | |
| `tdd-workflow` | **aperto** | 0 `Livewire::test`; `migrate:fresh` non mockato in `ScheduleStatusWidgetTest.php:14` |
| `documentation-sync` | **fatto in questo giro** | gap-fill purpose/architecture/decision-log/epics/brainstorming; 101/625 `.md` senza frontmatter |
| `context-engineering` | ok | story 12.1 riaperta dal decision-log (D-4) |

## Inventario misurato

| Voce | N |
|---|---:|
| app PHP | 176 |
| test | 84 |
| resources | 9 |
| actions | 16 |
| services | 1 |
| policies (files approx) | 32 |

## Gate osservati

- PHPStan `Modules` (2026-11-16): 0 errori
- Pest: pending (ambiente testing)

## Anti-pattern vietati

- baseline/`@phpstan-ignore` senza motivazione
- test svuotati per silenziare errori
- migrate:fresh / RefreshDatabase / --force
- docs con date nel nome file
- comportamento o screenshot inventati
| test PHP / `*Test.php` / casi Pest | 55 / 49 / 369 |
| Models / Policy / Resource | 17 / 16 / 9 |
| Pagine standalone / pagine Resource / Widget | 4 / 26 / 8 |
| Actions / Services | 16 / 1 |
| Migration | 14 |
| Lang IT | 57 |
| `return true` in Policy | 5 (2 `before()`, 3 `create()`) |
| Marker conflitto | 0 |

## Gate osservati

- PHPStan `Modules/Job` (`--no-progress`): **0 errori**.
- Pest `Modules/Job/tests` su scratch DB: **parziale** — `JobStatusAuthorizationTest` 17 pass; suite completa non eseguita per carico macchina.

## Anti-pattern vietati

- baseline/`@phpstan-ignore` senza motivazione
- test svuotati per silenziare errori
- `migrate:fresh` / `RefreshDatabase` / `--force`
- docs con date nel nome file
- comportamento o screenshot inventati

### Stato misurato

`migrate:fresh` in produzione/CI: 0; in test: 6 occorrenze, 5 negative con mock, **1 non mockata** (P1-3). `RefreshDatabase`: 0. Baseline/`@phpstan-ignore`: 0. `dd()`: 1 (legacy).

## Riferimenti

- [00-index](#00-index)
- [BMAD audit](../audit.md)

<a id="00-index"></a>

## ECC — modulo Job

Fonte `ecc/00-index.md`, tipo index, stato in-progress, aggiornata 2026-11-16.

Collega le verifiche ECC al workflow PTVX (BMAD → lock → fix → PHPStan/Pest → docs).

| Controllo | Stato | Evidenza |
|---|---|---|
| Inventario statico | verificato | ../bmad/audits/job-audit.md |
| PHPStan | 0 su tree Modules (2026-11-16) | comando in audit |
| Pest | pending | ambiente testing |
| Security review | pending | story figlie P0/P1 |
| Docs pack | aggiornato | questo indice + audit ECC |
| Inventario statico | verificato (2026-11-16) | [audit profondo](../audits/job-audit.md) |
| PHPStan `Modules/Job` | **0 errori**; 0 anche sul tree `Modules` (2026-11-16) | comando in audit |
| Pest | parziale: 17 pass (`JobStatusAuthorizationTest`), suite completa non eseguita | [audit § Gate](../audits/job-audit.md#gate) |
| Security review | **aperta** — 2 P0, 2 P1 alla baseline; P0-1 (policy create) chiuso da E1 ([story](../../stories/0005-e1-job-policy-create-deny.story.md), in review) | [finding](../audits/job-audit.md#finding) |
| Docs pack | aggiornato (gap-fill) | [audit](../audit.md), [epics](../epics.md), [architecture](../../wiki/reference/raccolta-storie-e-requisiti.md#architecture-93fb08bfac) |

Dettaglio: [job-ecc-audit.md](job-ecc-audit.md)
