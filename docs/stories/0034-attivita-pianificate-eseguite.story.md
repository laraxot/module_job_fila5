---
created: 2026-12-28
updated: 2026-12-29
title: "Job: le attività pianificate salvate a database vengono eseguite"
type: story
status: review
date: 2026-12-28
module: Job
issues: [1365]
related:
  - ../README.md
qmd: "job schedules database scheduler RegisterDatabaseSchedulesAction allowed_commands tinyint escape"
---

# Job: le attività pianificate salvate a database vengono eseguite

## Context and Problem Statement

Le righe attive di `schedules` non giravano: `GetActiveSchedulesAction` non aveva chiamanti e falliva comunque
(`config('job::model')` non esiste), e la registrazione in `JobServiceProvider` era commentata. Come farle eseguire senza
dare a `job::admin` l'esecuzione di qualsiasi comando artisan?

## Decision Drivers

- Il modulo offriva tutti i comandi, anche `migrate:fresh` e `xot:execute-sql`; le righe nascono attive; `job::admin` salta le policy.
- Una riga rotta o un database fermo non devono bloccare backup e controlli pianificati nel codice.
- `migrate` su un database vuoto non deve cercare la tabella `schedules`.

## Considered Options

- Registrare tutte le righe attive.
- Registrare solo i comandi di un elenco chiuso.
- Togliere la voce dal menu.

## Decision Outcome

Chosen option: "elenco chiuso", because fa funzionare la pagina senza aprire una via per comandi arbitrari.
`RegisterDatabaseSchedulesAction` parte da `CommandStarting` solo per `schedule:run|list|test|finish`.

### Due trappole trovate

- Su MySQL `status` e' un tinyint: `status IN ('active', '1')` prende anche le righe a 0. Lo stato si decide in PHP.
  `Schedule::scopeActive()` ha ancora il difetto e non e' usato qui.
- `Schedule::command($nome, $parametri)` non mette fra apici i valori che cominciano per `--`: ogni valore passa da `escapeArgument`.
- Terza trappola (revisione 2026-12-29, lotto A): `Command::getDefinition()` include le opzioni globali di Artisan, quindi
  il form offriva `--env` e una riga poteva spostare un comando ammesso su un altro ambiente. Form e registrazione
  usano ora `getNativeDefinition()` (solo opzioni proprie del comando); una riga con opzione globale si salta come le
  altre righe rotte. Test scritti, gate locali pendenti in questa corsia (niente WSL): da eseguire prima di chiudere.

### Consequences

- Le righe gia' presenti con un comando ammesso partono al primo `schedule:run` dopo il rilascio.
- Non realizzati: webhook, email dell'esito, file di log, interruttore attiva/disattiva nel modulo.
- `ExecuteTaskAction` riguarda la tabella `tasks` ed e' ancora da realizzare o togliere.

## Verifica

MariaDB 10.11 usa-e-getta, PHP 8.4.29: suite Job 446 verdi prima, 462 dopo. `php artisan schedule:run` reale su cinque righe: prima
nessuna eseguita, dopo solo le due attive e ammesse (una in background), con storico.

## Rollback

`JOB_DATABASE_SCHEDULE_COMMANDS=` (vuoto) e `php artisan config:clear` fermano tutte le righe senza rilascio. Nessuna migrazione, nessun pacchetto cambiato.
