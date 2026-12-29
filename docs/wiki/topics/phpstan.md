---
title: "PHPStan nel modulo Job"
type: topic
status: historical
created: 2026-12-24
updated: 2026-12-24
tags: [phpstan]
qmd: "job phpstan"
---

# PHPStan nel modulo Job

> Storico: i resoconti che seguono hanno date e livelli diversi e si contraddicono fra loro. Per lo stato attuale vale solo una nuova esecuzione di `./vendor/bin/phpstan analyse Modules` da `laravel/`.

<a id="phpstan-compliance"></a>

## PHPStan Level 10 Compliance Status

_Fonte: `phpstan-compliance-status.md`_

**Status**: ✅ FULLY COMPLIANT (0 errors)

### Summary
The Job module is now fully compliant with PHPStan Level 10 analysis. All static analysis errors have been resolved, ensuring type safety and code quality.

### Fixed Issues

#### 1. SortBy Callable Type Hint
**Problem**: PHPStan doesn't accept type hints in sortBy callbacks
**Solution**: Removed type hint from the closure
**File**: `app/Actions/GetTaskCommandsAction.php`
**Details**: Changed from `static function (Command $command): string` to `function ($command)`

#### 2. Type Safety in Command Processing
**Problem**: Mixed type in collection processing
**Solution**: Added proper type assertions
**File**: `app/Actions/GetTaskCommandsAction.php`
**Details**: Used Webmozart Assert for type safety

### Compliance Verification
```bash
./vendor/bin/phpstan analyse Modules/Job --level=10 --memory-limit=-1
# Result: [OK] No errors
```

### Best Practices Implemented

## PHPStan Compliance - Job Module

_Fonte: `phpstan-compliance.md`_

### Status: ✅ FULLY COMPLIANT

**PHPStan Level:** 9 (Maximum)
**Files Analyzed:** 206
**Errors Found:** 0

### Compliance Summary

The Job module is fully compliant with PHPStan level 9 analysis, demonstrating:

- ✅ Rigorous type hints implementation
- ✅ Proper null handling
- ✅ Correct array structure definitions
- ✅ Filament 4.x compatibility
- ✅ Safe function usage
- ✅ Strict types declaration

### Module Features

This module provides job management functionality including:
- Job posting and management
- Application processing
- Candidate tracking
- Employment workflows

### Filament 4.x Compatibility

All Filament components verified for compatibility:

## Job Module — PHPStan Type Compliance

_Fonte: `wiki/concepts/phpstan-compliance.md`_

### Status

✅ **COMPLIANT** — 0 errors in PHPStan level: max

```
Module:   Job
Path:     laravel/Modules/Job/
Status:   GREEN
Errors:   0
Level:    max
Updated:  2026-06-10
```

### Module Structure

```
Job/
├── Actions/          Type-safe action classes
├── Dtos/            Data transfer objects with types
├── Models/          Eloquent models with attributes
├── Services/        Business logic services
├── Http/
│   ├── Controllers/  Request handlers with return types
│   └── Requests/     Form requests with validation
├── Filament/        Admin panel integrations
├── Tests/           Test suite
└── docs/            Module documentation
```

<a id="phpstan-fixes"></a>

## 🔧 PHPStan Fixes - Modulo Job - Gennaio 2025

_Fonte: `phpstan-fixes-conflict.md`, stesso testo in `phpstan-fixes-renamed.md`_

**Status**: ✅ COMPLETATO CON SUCCESSO
**Errori Corretti**: 1 errore di sintassi constructor

### 📋 Panoramica Correzioni

#### ✅ **Errori Risolti**

##### **1. TaskCompleted.php - Sintassi Constructor**
- **File**: `app/Notifications/TaskCompleted.php`
- **Linea**: 53
- **Problema**: Sintassi constructor con proprietà readonly non riconosciuta da PHPStan
- **Soluzione**: Convertito a sintassi tradizionale con proprietà esplicita

**Prima (ERRATO):**
```php
class TaskCompleted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly string $output,
    ) {}
}
```

**Dopo (CORRETTO):**
```php
class TaskCompleted extends Notification implements ShouldQueue
```

## 🔧 PHPStan Fixes - Modulo Job - Gennaio 2025

_Fonte: `phpstan-fixes-gennaio-archive.md`, stesso testo in `phpstan-fixes-gennaio.md`, `phpstan-fixes-january-conflict.md`_

**Data**: 27 Gennaio 2025
**Status**: ✅ COMPLETATO CON SUCCESSO
**Errori Corretti**: 1 errore di sintassi constructor

### 📋 Panoramica Correzioni

#### ✅ **Errori Risolti**

##### **1. TaskCompleted.php - Sintassi Constructor**
- **File**: `app/Notifications/TaskCompleted.php`
- **Linea**: 53
- **Problema**: Sintassi constructor con proprietà readonly non riconosciuta da PHPStan
- **Soluzione**: Convertito a sintassi tradizionale con proprietà esplicita

**Prima (ERRATO):**
```php
class TaskCompleted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly string $output,
    ) {}
}
```

**Dopo (CORRETTO):**
```php
```

## PHPStan Fixes - Gennaio 2025

_Fonte: `phpstan-fixes-january.md`_

### Modulo Job - Correzioni Completate

#### File Corretto

**Modules/Job/app/Models/Result.php**

#### Errori Risolti

1. **PHPDoc tag @property-read per `$creator`**
   - Prima: `@property-read \Modules\Xot\Contracts\ProfileContract|null $creator`
   - Dopo: `@property-read \Modules\Xot\Contracts\ProfileContract|null $creator`

2. **PHPDoc tag @property-read per `$updater`**
   - Prima: `@property-read \Modules\Xot\Contracts\ProfileContract|null $updater`
   - Dopo: `@property-read \Modules\Xot\Contracts\ProfileContract|null $updater`

3. **PHPDoc tag @method per `factory()`**
   - Verificato che il namespace sia corretto: `\Modules\Job\Database\Factories\ResultFactory`

### Pattern Applicato

#### PHPDoc Contracts
- Utilizzare sempre `ProfileContract` invece di `Profile` nei PHPDoc
- Namespace completo per Factory: `Modules\{Module}\Database\Factories\{Model}Factory`

### Risultati

- **Errori PHPStan**: 0

## PHPStan Fixes - Modulo Job

_Fonte: `phpstan-fixes-session.md`_

### 🔄 Status: IN PROGRESS - 49 Errori Rimanenti

**PHPStan Level**: Max
**Errori Risolti**: 58 → 49 (-9 errori) ✅

---

### 📊 Correzioni Implementate

#### 1. Rimozione Generic Type da HasXotFactory ✅
**File**: `app/Models/BaseModel.php:23`

#### 2. Aggiunta Casts Mancanti in JobBatch ✅
**File**: `app/Models/JobBatch.php` - Aggiunte properties: total_jobs, pending_jobs, failed_jobs, name

#### 3. Aggiunta Casts Completi in Task ✅
**File**: `app/Models/Task.php` - 25 properties complete con casts

#### 4. Fix Type Safety in autoCleanup() ✅
**File**: `app/Models/Task.php:245` - Type narrowing per auto_cleanup_num e auto_cleanup_type

#### 5. Array Associativi in Filament Actions ✅
**File**: `app/Filament/Resources/ScheduleResource/Pages/ListSchedules.php`

#### 6. Fix Generic Type in TaskComment ✅
**File**: `app/Models/TaskComment.php:30`

#### 7. Fix Return Type in TaskCompleted Notification ✅

## PHPStan Fixes — Job

_Fonte: `phpstan-fixes.md`_

### 2026-06-10 — STORY-307 · L10 · 0 errori codice

795→0. [#336](https://github.com/laraxot/base_fixcity_fila5/issues/336). `GetTaskFrequenciesAction` + test Assert.

---

### Storico — Gennaio 2025

### ✅ Stato complessivo

Il modulo Job è completamente conforme al livello PHPStan 7 con **0 errori rimanenti**. Le correzioni riguardano sia i modelli Eloquent sia le Filament Resources, in modo allineato con le convenzioni `XotBase`.

---

### 🔧 Correzioni implementate

#### 1. Modello `Modules/Job/app/Models/Result.php`

- Allineati i PHPDoc `@property-read` a `\Modules\Xot\Contracts\ProfileContract|null` per gli attributi `creator` e `updater`.
- Verificato e documentato il metodo `factory()` con il namespace completo `\Modules\Job\Database\Factories\ResultFactory`.

#### 2. Filament Resource `FailedJobResource/Pages/ListFailedJobs.php`

- `getHeaderActions()` ora restituisce array associativi con chiavi string coerenti.
- PHPDoc aggiornato a `@return array<string, \Filament\Actions\Action>` secondo gli standard Filament/Xot.

---

<a id="phpstan-level"></a>

## PHPStan Level 10 Compliance - Job Module

_Fonte: `legacy/phpstan-level-10-compliance.md`_

**Ultimo aggiornamento**: 2025-12-10
**Status**: ✅ Completamente conforme a PHPStan Level 10

### 📊 Stato Corrente
- **Errori PHPStan**: 0
- **Livello analisi**: Level 10 (massimo)
- **Data ultima verifica**: 2025-12-10

### 🔧 Correzioni Applicate

#### 1. sortBy Callable Type Hint
**Problema**: PHPStan non accetta type hints in callback sortBy
- **File corretto**: `app/Actions/GetTaskCommandsAction.php`
- **Errore**: `sortBy callable type hint issue`
- **Soluzione**: Rimosso il type hint dalla closure

```php
// PRIMA (errore PHPStan)
return $all_commands->sortBy(static function (Command $command): string {
    // ...
});

// DOPO (corretto)
return $all_commands->sortBy(function ($command) {
    /** @var \Symfony\Component\Console\Command\Command $command */
    // ...
});
```

## PHPStan Level 10 Fixes - Modulo Job

_Fonte: `legacy/phpstan-level-10-fixes.md`_

### Data: 2025-01-22
### Status: ✅ COMPLETATO (0 errori)

### 🎯 FILOSOFIA E BUSINESS LOGIC

#### Scopo del Modulo
Il modulo **Job** è il sistema di gestione code e job scheduling più avanzato per Laravel. Fornisce:

- **⚡ Multi-Queue Support**: Redis, Database, SQS, Beanstalkd
- **🔄 Advanced Scheduling**: Pianificazione avanzata di job ricorrenti
- **📊 Real-Time Monitoring**: Monitoraggio in tempo reale
- **🎯 Priority System**: Sistema di priorità per job critici
- **🏗️ Batch Processing**: Elaborazione batch scalabile

#### Architettura
- **Scalabilità**: Design per high-throughput
- **Affidabilità**: Retry logic e dead letter queues
- **Visibilità**: Dashboard e analytics integrate
- **Semplicità**: API intuitiva con potenza enterprise

### 📋 CORREZIONI APPLICATE

#### 1. ScheduleArguments.php - Type Narrowing Optimization

**File**: `app/Filament/Columns/ScheduleArguments.php`

**Problema Iniziale:**
```php
```

## PHPStan Level 10 Compliance - Job Module

_Fonte: `phpstan-level-10-compliance.md`_

**Ultimo aggiornamento**: [DATE]
**Status**: ✅ Completamente conforme a PHPStan Level 10

### 📊 Stato Corrente
- **Errori PHPStan**: 0
- **Livello analisi**: Level 10 (massimo)
- **Data ultima verifica**: [DATE]

### 🔧 Correzioni Applicate

#### 1. sortBy Callable Type Hint
**Problema**: PHPStan non accetta type hints in callback sortBy
- **File corretto**: `app/Actions/GetTaskCommandsAction.php`
- **Errore**: `sortBy callable type hint issue`
- **Soluzione**: Rimosso il type hint dalla closure

```php
// PRIMA (errore PHPStan)
return $all_commands->sortBy(static function (Command $command): string {
    // ...
});

// DOPO (corretto)
return $all_commands->sortBy(function ($command) {
    /** @var \Symfony\Component\Console\Command\Command $command */
    // ...
});
```

## PHPStan Level 10 Fixes - Modulo Job

_Fonte: `phpstan-level-10-fixes.md`_

### Data: [DATE]
### Status: ✅ COMPLETATO (0 errori)

### 🎯 FILOSOFIA E BUSINESS LOGIC

#### Scopo del Modulo
Il modulo **Job** è il sistema di gestione code e job scheduling più avanzato per Laravel. Fornisce:

- **⚡ Multi-Queue Support**: Redis, Database, SQS, Beanstalkd
- **🔄 Advanced Scheduling**: Pianificazione avanzata di job ricorrenti
- **📊 Real-Time Monitoring**: Monitoraggio in tempo reale
- **🎯 Priority System**: Sistema di priorità per job critici
- **🏗️ Batch Processing**: Elaborazione batch scalabile

#### Architettura
- **Scalabilità**: Design per high-throughput
- **Affidabilità**: Retry logic e dead letter queues
- **Visibilità**: Dashboard e analytics integrate
- **Semplicità**: API intuitiva con potenza enterprise

### 📋 CORREZIONI APPLICATE

#### 1. ScheduleArguments.php - Type Narrowing Optimization

**File**: `app/Filament/Columns/ScheduleArguments.php`

**Problema Iniziale:**
```php
```

