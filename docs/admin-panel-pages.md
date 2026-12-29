---
title: "Pannello Job: pagine interne"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#625
---
# Pannello Job: pagine interne

Pagina a cui rimandano i docblock `@see` delle tabelle, dei widget e delle pagine del pannello Job.

## Elenchi

Job falliti, lotti, esecuzioni, job in coda, importazioni ed esportazioni leggono payload ed errori con le action
`Describe*Action` (`DescribeFailedJobAction`, `DescribeJobBatchAction`, `DescribeQueuedJobAction`,
`DescribeImportExportRunAction`): job e soggetto leggibili, messaggio d'errore e suggerimento, stato del lotto.
Le esecuzioni (`JobManagerResource`) sono un registro: solo elenco.

`Actions/Queue/RetryFailedJobsAction` è l'unico punto per `queue:retry` (uno per uuid o tutti), usato dall'elenco dei
job falliti e dal Job Monitor.

## Job Monitor (`Filament/Pages/JobMonitor`)

Solo widget che leggono il database, nessun comando artisan all'apertura:

- `Widgets/JobMonitorOverviewWidget`: in coda (e in esecuzione), job falliti, esecuzioni delle ultime 24 ore con
  riuscite/fallite, lotti in corso (e con job falliti). Colore = c'è da intervenire; ogni riquadro porta all'elenco.
  Diverso dal `QueueOverviewWidget` della dashboard del modulo (in attesa, falliti, ultima importazione).
- `Widgets/FailedJobsWidget`: ultimi 5 job falliti (job e messaggio da `FailedJobsTable::describe()`), "Riprova" per
  riga, "Riprova tutti", "Vedi tutti"; stato vuoto «Nessun job fallito».
- `Widgets/LatestJobRunsWidget`: ultime 8 esecuzioni con esito e durata (`JobManagersTable::duration()`); "Vedi tutte".

Prima la pagina mostrava l'output testuale di `queue:monitor` e `worker:check` dentro `JobStatusWidget`:
**`worker:check` avviava un `queue:listen` a ogni visita**, la tendina del widget riscriveva `QUEUE_CONNECTION` in `.env`
dal browser e c'era un pulsante "1000 azioni di prova". `JobStatusWidget` resta nel modulo ma la pagina non lo usa.

## Job Status (`Filament/Pages/JobStatus`)

`Widgets/QueueConfigurationWidget` in sola lettura dalla config (connessione e cosa comporta il driver — `sync` =
nessun worker —, tabella dei job falliti, dei lotti, `retry_after`), poi i comandi in due gruppi: manutenzione (grigi) e
pulizia (rossi, chiedono conferma). Allowlist a match esatto (`AssertAllowedArtisanCommandAction`, ADR 0001, story Job
0031); etichette in `lang/*/job_status.php` (`commands.*`, chiave = comando con `:`, spazi e `-` sostituiti da `_`),
comando nel tooltip, output con escape. Tolto dalla pagina il widget orologio, che lanciava `queue:listen` dentro la
richiesta web.

Test: `tests/Feature/Filament/JobMonitorTest.php`.
