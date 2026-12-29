---
title: "Manuale Job"
type: manuals-index
status: active
module: Job
audience: utente, amministratore, super-admin, agente AI
created: 2026-12-27
updated: 2026-12-29
issues: [1337, 1290]
qmd: "manuale job indice ingresso pannello ruoli menu problemi"
---

# Manuale Job

Job tiene sotto controllo i **lavori in background**: coda, job falliti, importazioni ed esportazioni.

## In breve

- **Dove**: pannello `/job/admin`, accesso da `/job/admin/login`
- **Per chi**: chi tiene in funzione il sistema
- **Attenzione**: le **Attività pianificate** vengono eseguite **solo con i comandi ammessi**: vedi [qui sotto](#le-attività-pianificate-quali-vengono-eseguite)
- **Non fa**: non corregge il codice di un job e non avvia il worker, che gira sul server

## Cosa vuoi fare?

| Voglio… | Vai a |
|---|---|
| Capire perché un export non arriva | [Un job non arriva: passo passo](#un-job-non-arriva-passo-passo) |
| Riprovare un job fallito | [Job falliti](manuale-utente.md#job-falliti) |
| Controllare importazioni e righe scartate | [Importazioni](manuale-utente.md#importazioni-e-righe-scartate) |
| Far partire un comando a orari fissi | **Attività pianificate**, con uno dei comandi ammessi: [quali e come](#le-attività-pianificate-quali-vengono-eseguite) |

## Chi può fare cosa

| Chi sei | Cosa puoi fare |
|---|---|
| Visitatore senza accesso | Niente: code e pianificazioni sono interne. Se un'operazione pubblica sembra ferma, segnala ora e azione a un amministratore |
| Utente dell'applicazione | Niente qui: vede solo gli effetti, per esempio un export pronto |
| `job::admin` | Entra nel pannello. **Job in coda, Job in attesa, Job falliti, Job eseguiti e Attività pianificate sono vuoti**: le righe le vede solo il super-admin |
| `super-admin` | Tutto, compresi Monitoraggio della coda, Comandi della coda, Stato dello scheduler e Impostazioni |

## Voci del pannello

| Voce del menu | A cosa serve | Codice |
|---|---|---|
| Job in coda, Job in attesa | Cosa aspetta di essere eseguito | [JobResource](../../app/Filament/Resources/JobResource.php) |
| Job falliti | Errore, nuovo tentativo, eliminazione | [FailedJobResource](../../app/Filament/Resources/FailedJobResource.php) |
| Job eseguiti | Storico delle esecuzioni | [JobManagerResource](../../app/Filament/Resources/JobManagerResource.php) |
| Batch di job | Avanzamento dei lotti | [JobBatchResource](../../app/Filament/Resources/JobBatchResource.php) |
| Importazioni, Righe scartate, Esportazioni | Esiti dei file | [ImportResource](../../app/Filament/Resources/ImportResource.php) |
| Attività pianificate | Comandi a orario fisso, da un elenco chiuso | [ScheduleResource](../../app/Filament/Resources/ScheduleResource.php) |
| Monitoraggio della coda, Comandi della coda | Stato e comandi in elenco chiuso. Solo super-admin | [JobStatus](../../app/Filament/Pages/JobStatus.php) |
| Stato dello scheduler | Dice se lo scheduler del server gira davvero. Solo super-admin | [Scheduler](../../app/Filament/Pages/Scheduler.php) |
| Impostazioni | Tentativi, durata massima e attesa del worker. Solo super-admin | [SettingPage](../../app/Filament/Pages/SettingPage.php) |

## Le attività pianificate: quali vengono eseguite

Dal 28 dicembre 2026 (#1365) le righe attive di **Attività pianificate** vengono eseguite davvero. Servono tre condizioni:

1. la riga è **attiva** e l'orario cron è valido;
2. il comando è fra quelli **ammessi**: `inspire`, `auth:clear-resets`, `cache:prune-stale-tags`, `backup:monitor`, `health:check`. Chi gestisce il server cambia l'elenco con `JOB_DATABASE_SCHEDULE_COMMANDS`;
3. sul server gira `php artisan schedule:run` ogni minuto: si controlla in **Stato dello scheduler**.

L'elenco è chiuso perché nel pannello entra anche `job::admin`, che non deve poter lanciare un comando qualsiasi. Una riga con un comando non ammesso resta visibile con la scritta «non viene eseguita: comando non ammesso».

Le esecuzioni si leggono aprendo la riga con **Dettaglio**, se è accesa la registrazione dei successi o degli errori.

**Non ancora realizzati**, anche se il modulo mostra i campi: webhook, invio dell'esito per email, file di log. Dal pannello non c'è un interruttore per spegnere una riga: per fermarla si elimina.

## Un job non arriva: passo passo

1. Entra come super-admin e guarda la dashboard: quanti job aspettano e quanti sono falliti.
2. Se ce ne sono di falliti, apri **Job falliti** e leggi l'errore prima di premere qualsiasi pulsante.
3. Risolta la causa, riprova **solo le righe selezionate**: «Riprova tutti» rilancia anche quelle con cause diverse.
4. Se la coda è ferma e non ci sono falliti, probabilmente il worker è fermo: va riavviato sul server.

## Se qualcosa non va

| Cosa vedi | Perché | Cosa fare |
|---|---|---|
| Un'attività pianificata non parte | Comando non ammesso, riga non attiva, cron non valido, ambiente diverso o scheduler del server fermo | Controlla la riga nell'elenco, poi **Stato dello scheduler**. Per ammettere un comando serve chi gestisce il server |
| Job falliti è vuoto ma qualcosa non funziona | Con `job::admin` l'elenco è sempre vuoto | Chiedi a un super-admin |
| Coda ferma da tempo | Worker fermo sul server | Chi gestisce il server lo riavvia |
| Hai eliminato un job fallito | Non è recuperabile da qui | Va richiesto di nuovo dall'applicazione |

## Limiti e stato delle prove

- 11 schermate reali del 28 dicembre 2026, con dati sintetici, nel [manuale completo](manuale-utente.md). Provano che le pagine si aprono, non che salvataggi e invii riescano. Nessuna da telefono.
- Non fotografate: Job in attesa, Job eseguiti, Esportazioni, Comandi della coda, Stato dello scheduler.
- Cambiare la connessione in Monitoraggio della coda riscrive il file `.env` senza chiedere conferma.
- Le schermate sono state fatte solo da super-admin: prova con gli altri ruoli e prova di accessibilità non ancora eseguite.

## Altre pagine

- [Guida amministratore e super-admin](admin.md)
- [Manuale completo](manuale-utente.md)

## Dove guardare nel codice

Percorsi dalla radice del repository, utili anche agli agenti AI.

- `laravel/Modules/Job/app/Actions/Schedule/GetActiveSchedulesAction.php`: legge le righe attive
- `laravel/Modules/Job/app/Actions/Schedule/RegisterDatabaseSchedulesAction.php`: le passa allo scheduler, con l'elenco chiuso e lo storico
- `laravel/Modules/Job/config/config.php`: comandi ammessi
- `laravel/Modules/Job/app/Actions/ExecuteTaskAction.php`: riguarda i vecchi `tasks`, non le attività pianificate; non è realizzata
- `laravel/Modules/Job/app/Providers/JobServiceProvider.php`: collegamento allo scheduler e suo segnale periodico
- `laravel/routes/console.php`: comandi che girano davvero a orari fissi
- `laravel/Modules/Job/app/Filament/Widgets/JobStatusWidget.php`: cosa succede aprendo il monitoraggio

## PDF derivato

`manuale-utente.pdf` in questa cartella e' rigenerato il 2026-12-29 da `manuale-utente.md` con `bin/build-manuals-pdf.py` (base dev cd6e358894bc, sha256 fonte: 4f1b718b17c006caa9164e6af4fa628ae34e23dc645e508a527ebb24a9448079); la fonte canonica resta il Markdown.

## Pagine confluite qui

Il 2026-12-28 (#1337) i contenuti ancora validi di `README.md` sono stati riuniti in questa pagina. I testi originali si leggono con
`git show 383b461ce3:<percorso del file>`.

Il 2026-12-29 (#1314) sono state tolte le pagine modello tornate con la sincronizzazione dei moduli (nessuna schermata, ruoli di altri progetti): elenco e testi in `docs/qualita/audits/documenti-consolidati-nelle-raccolte.csv`.

---

[Tutti i manuali](../../../../../docs/manuals/index.md) · [Regole dei file Markdown](../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md)
