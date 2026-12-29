---
title: "Job: pagine interne del pannello e factory dei modelli"
type: guide
updated: 2026-12-29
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

<a id="factories-2cdcec5b16"></a>

## Job: factory dei modelli

Ogni factory crea un record che si rilegge dal database. Test di guardia:
`tests/Feature/Factories/JobFactoriesTest.php` (un caso per factory, piu' payload del job fallito e stati delle
esecuzioni). Le factory danno anche i dati del pannello Job nel database demo (vedi sotto).

| Modello | Tabella | Problema | Causa e correzione |
|---|---|---|---|
| `FailedJob` | `failed_jobs` | `Unknown column 'updated_at'` | La tabella e' quella del queue worker di Laravel: solo `failed_at`. Il modello aveva i timestamp di Eloquent: ora `$timestamps = false` e cast `failed_at => datetime`. La factory non inventa piu' l'`id` (collisioni) e scrive un payload come quello vero (`displayName`, `data.commandName`), che la tabella dei job falliti legge. |
| `JobManager` | `job_managers` | `Unknown column 'updated_at'` | Il modello usa i timestamp e `prunable()` cancella per `created_at`, come la tabella originale di mooxphp/jobs; la create non li aveva. Migrazione additiva `2026_12_27_000001_add_timestamps_to_job_managers_table` (`updateTimestamps`). Factory con esecuzione riuscita di default e stati `failed()` e `running()`. |
| `Export` | `exports` | `Call to undefined method Export::factory()` | Estende il modello di Filament, non il `BaseModel` del modulo, quindi non aveva il trait della factory: aggiunto `HasXotFactory`. La factory era vuota (e `file_disk`, `exporter`, `total_rows` sono obbligatori): ora un'esportazione completata. |
| `Import` | `imports` | `Field 'file_name' doesn't have a default value` | Factory vuota: ora un'importazione completata (file, importer, righe). |
| `JobBatch` | `job_batches` | `Data truncated for column 'cancelled_at'` | La tabella del Bus di Laravel salva le date come interi Unix; i cast `datetime` scrivevano `Y-m-d H:i:s`. Il modello ora ha `$dateFormat = 'U'` (anche per i lotti scritti dal pannello). Factory con lotto finito, `failing()` e `pending()`. |
| `Job` (e `JobsWaiting`) | `jobs` | `Data truncated for column 'created_at'` | Come sopra per la coda database (`created_at`, `available_at`, `reserved_at` interi): `$dateFormat = 'U'` e `UPDATED_AT = null` (il worker non lo scrive). Factory con payload vero, `reserved()` per un job in esecuzione. |
| `FailedImportRow` | `failed_import_rows` | `Field 'data' doesn't have a default value` | Factory vuota: ora dati della riga, errore di validazione e importazione collegata (chiave esterna). |

### Seeder

`JobDatabaseSeeder` chiama i seeder delle entita', tutti vuoti: girano senza errori e non scrivono nulla. I dati
demo del monitor (job falliti, esecuzioni, esportazioni) li crea `Themes/Meetup/docs/manuale-utente/tools/seed-demo.php`
con queste factory.
