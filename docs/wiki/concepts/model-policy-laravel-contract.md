---
created: 2026-09-26
qmd: "model policy laravel contract"
issues: []
discussions: []
title: Policy modello — contratto Laravel (Job)
type: concept
module: Job
confidence: high
updated: '2026-12-24'
tags: [job, policy, laravel, filament]
related:
  - ../../../../../../docs/wiki/concepts/model-policy-laravel-contract.md
  - ../../../Xot/docs/wiki/concepts/policy-inheritance-strategy.md
  - ../../ponytail-audit-over-engineering.md
---

# Policy modello — contratto Laravel (Job)

Delta modulo. Hub progetto: [docs/wiki/concepts/model-policy-laravel-contract.md](../../../../../../docs/wiki/concepts/model-policy-laravel-contract.md).

## Scopo

Ogni modello Eloquent/Filament con autorizzazione deve avere la propria classe `Modules\Job\Models\Policies\{Model}Policy`.

## Perché non sono «vuote» o eliminabili

Laravel risolve la policy per **convenzione di naming** (`Export` → `ExportPolicy`) quando si chiama:

- `$this->authorize()` / `Gate::authorize()`
- Filament `->authorize()` su Resource e azioni
- `$user->can('update', $export)`

Un file che estende solo `JobBasePolicy` senza metodi propri **non è codice morto**: è il **binding** tra modello e gerarchia policy del modulo.

## Inventario Job (2026-06-30)

15 policy modello + `JobBasePolicy`: `Export`, `Import`, `FailedImportRow`, `Frequency`, `JobManager`, `JobsWaiting`, `Parameter`, `Result`, `Schedule`, `ScheduleHistory`, `Task`, `TaskComment`, `Job`, `JobBatch`, `FailedJob`.

## Pattern canonico

```php
abstract class JobBasePolicy
{
    public function before(UserContract $user, string $_ability): ?bool { /* … */ }
}

// OBBLIGATORIO per Laravel — forma minima valida
class ExportPolicy extends JobBasePolicy {}
```

Variante con permessi espliciti: metodi `viewAny`, `create`, … con `hasPermissionTo()`.

## Anti-pattern (vietato)

- ❌ Cancellare `ExportPolicy` perché «sembra stub»
- ❌ Unificare tutte le policy in un solo file
- ❌ Rinominare in `.bak` senza sostituire il mapping Gate

## Collegamenti

- [policy-inheritance-strategy.md](../../../Xot/docs/wiki/concepts/policy-inheritance-strategy.md)
- [policy-restoration-incident.md](#policy-restoration-incident)

<a id="policy-restoration-incident"></a>

## Ripristino policy Job: incidente ponytail

Fonte `wiki/concepts/policy-restoration-incident.md`, tipo troubleshooting, creata 2026-09-26, aggiornata 2026-06-30.

### Cosa è successo

Finding ponytail J1 classificava le policy `extends JobBasePolicy {}` come YAGNI eliminabili. **Errore grave**: sono contratto Laravel.

### File ripristinati (da git `abd3e2d7f`)

| Policy | Modello |
|--------|---------|
| `ExportPolicy` | `Export` |
| `ImportPolicy` | `Import` |
| `FailedImportRowPolicy` | `FailedImportRow` |
| `FrequencyPolicy` | `Frequency` |
| `JobManagerPolicy` | `JobManager` |
| `JobsWaitingPolicy` | `JobsWaiting` |
| `ParameterPolicy` | `Parameter` |
| `ResultPolicy` | `Result` |

Stato attuale: **16** file in `app/Models/Policies/` (15 modello + `JobBasePolicy`).

### Forma canonica accettata

`ExportPolicy` può restare minima (`class ExportPolicy extends JobBasePolicy {}`): confermato dal team.

### Prevenzione

- Hub progetto: [modules-structure-rules.md#sacred-artifacts-never-delete](../../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#sacred-artifacts-never-delete)
- Guard: `bash bashscripts/tools/guard-model-policy-delete.sh`
- Finding J1 rimosso da [ponytail-audit-over-engineering.md](../reference/raccolta-verifiche.md#ponytail-audit-over-engineering-3b0962b141)
