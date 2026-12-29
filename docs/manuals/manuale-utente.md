---
title: "Manuale utente — Pannello Job"
document_type: guide
status: active
module: Job
updated: 2026-12-28
qmd: "manuale utente job pannello admin"
---

# Manuale utente — Pannello Job

Questo manuale descrive il pannello del modulo **Job**, su `/job/admin`. Ogni schermata è una cattura reale, con
data e rotta nella didascalia e la sua impronta in `screenshots.json`. I dati che si vedono sono inventati per la prova.

## Scopo

Un «job» è un lavoro che l'applicazione svolge dietro le quinte: rigenerare un report, importare un file, inviare
messaggi. I job aspettano in una coda e un programma sul server, il *worker*, li esegue uno alla volta. Questo pannello
serve a capire se la coda avanza, a leggere perché un job è fallito e a riprovarlo.

## Accesso

Pagina di accesso: `/job/admin/login`. Campi **Email** e **Password** (il pulsante «Mostra password» la rende
leggibile), casella **Ricordami** e link **Hai smarrito la password?**.

![Pagina di accesso con i campi Email e Password, la casella Ricordami e il pulsante Accedi](assets/job-admin-login.webp)

*Figura: pagina di accesso al pannello — schermata reale del 28 dicembre 2026 (`/job/admin/login`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Chi può entrare, secondo il codice:

- i ruoli `super-admin` e `job::admin` superano i controlli sugli elenchi (`JobBasePolicy::before()`);
- le righe di **Job falliti** le vede solo il `super-admin` (`FailedJobResource::getEloquentQuery()`);
- **Monitoraggio della coda**, **Comandi della coda**, **Stato dello scheduler** e **Impostazioni** sono del solo
  `super-admin` (`SuperAdminOnlyTrait`).

Le schermate sono state prese con un utente `super-admin`: il pannello visto da `job::admin` non è stato provato.

## Il menu

| Gruppo | Voci |
|---|---|
| Coda | Job in coda, Job in attesa, Job falliti, Job eseguiti, Batch di job, Monitoraggio della coda, Comandi della coda |
| Pianificazione | Stato dello scheduler, Attività pianificate |
| Importazioni ed esportazioni | Importazioni, Righe scartate, Esportazioni |
| Configurazione | Impostazioni |

Il numero accanto a una voce è il conteggio delle righe; può restare indietro di qualche minuto. «Pannello principale»,
in fondo, riporta al pannello generale.

## Dashboard

Rotta: `/job/admin`.

![Dashboard con tre riquadri: job in attesa, job falliti e ultima importazione](assets/job-admin-dashboard.webp)

*Figura: dashboard con i numeri della coda — schermata reale del 28 dicembre 2026 (`/job/admin`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Tre riquadri: quanti job aspettano (e quanti sono in esecuzione), quanti sono falliti, quando è avvenuta l'ultima
importazione e con quante righe riuscite. Se «Job falliti» non è zero, parti da lì.

## Job in coda

Rotta: `/job/admin/jobs`.

![Elenco dei job in coda con stato, nome del job, coda, tentativi e orari](assets/job-admin-jobs.webp)

*Figura: elenco dei job in coda — schermata reale del 28 dicembre 2026 (`/job/admin/jobs`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

L'elenco è nell'ordine in cui il worker prende i job e si aggiorna ogni 10 secondi. Gli stati sono **In attesa**,
**Programmato** (partirà più tardi, vedi «Eseguibile da»), **In esecuzione** e **Da riprendere** (preso da un worker che non lo ha chiuso). «Filtra» restringe per stato e per coda;
l'occhio apre il dettaglio, il cestino toglie il job dalla coda.

**Se i job restano «In attesa» a lungo**, di solito il worker è fermo: avvisa chi gestisce il server.

## Job falliti

Rotta: `/job/admin/failed-jobs`.

![Elenco dei job falliti con il motivo, cosa fare e pulsanti Riprova tutti ed Elimina tutti](assets/job-admin-failed-jobs.webp)

*Figura: elenco dei job falliti — schermata reale del 28 dicembre 2026 (`/job/admin/failed-jobs`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

L'elenco è visibile solo al `super-admin`: chi ha il ruolo `job::admin` apre la pagina ma la trova vuota e senza
pulsanti. Le colonne dicono quando, che cosa non è riuscito (con un nome in parole, per esempio «Importazione da file»)
e il motivo con cosa fare; il messaggio tecnico è nel dettaglio, che si apre con l'occhio. «Filtra» restringe per **Tipo di job**, **Falliti dal** e **Falliti fino al**, per esempio ai soli inviti di ieri.

Riprovare uno o più job:

1. leggi l'errore e risolvi la causa;
2. premi **Riprova** sulla riga, oppure seleziona più righe e scegli **Riprova selezionati**;
3. conferma: i job tornano in coda e vengono rieseguiti.

Se la causa c'è ancora, il job fallisce di nuovo e ricompare qui. Per scartare un job usa il cestino sulla riga o
**Elimina selezionati**: un job eliminato non si può più riprovare, quindi un messaggio non
ancora partito non partirà più da qui.

**Riprova tutti** ed **Elimina tutti**, in alto, **ignorano i filtri** e agiscono su tutti i job falliti. Ogni operazione
chiede conferma e resta nel registro attività, con chi l'ha fatta e quanti job ha toccato. Per questo manuale nessun
pulsante è stato premuto.

## Batch di job

Rotta: `/job/admin/job-batches`.

![Elenco dei batch con stato, avanzamento in percentuale, job falliti e durata](assets/job-admin-job-batches.webp)

*Figura: elenco dei batch di job — schermata reale del 28 dicembre 2026 (`/job/admin/job-batches`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Un batch è un gruppo di job avviati insieme. Si vedono stato, avanzamento, job falliti e durata. **Pulisci batch vecchi**
cancella quelli più vecchi di 24 ore, dopo conferma.

## Monitoraggio della coda

Rotta: `/job/admin/job-monitor` (solo `super-admin`).

![Stato delle code default, queue01 ed emails e, sotto, l'elenco dei comandi con il pulsante Esegui](assets/job-admin-job-monitor.webp)

*Figura: stato della coda e comandi — schermata reale del 28 dicembre 2026 (`/job/admin/job-monitor`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

In alto i conteggi e lo stato di ogni coda; sotto, i comandi. Aprire la pagina è di sola lettura: non avvia il worker.

- I pulsanti rossi cancellano dati e chiedono conferma.
- **Connessione della coda** cambia il modo in cui l'applicazione accoda i lavori, scrivendolo nel file `.env` del
  server. Il cambio parte appena scegli una voce, **senza conferma**: non toccarlo se non sai cosa comporta.
- **Metti in coda 1000 job di prova** serve solo alle prove di carico.

La pagina **Comandi della coda** (`/job/admin/job-status`) offre gli stessi comandi più l'elenco delle
rotte. Nessun pulsante avvia il worker: si gestisce sul server. Nessun comando è stato eseguito per questo manuale.

## Attività pianificate

Rotta: `/job/admin/schedules`.

![Elenco delle attività pianificate con stato, comando, orario cron, ambienti e opzioni](assets/job-admin-schedules.webp)

*Figura: elenco delle attività pianificate — schermata reale del 28 dicembre 2026 (`/job/admin/schedules`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Una riga **attiva** viene eseguita all'orario indicato se il comando è fra quelli **ammessi** e se lo scheduler del server
è acceso (si controlla in **Stato dello scheduler**, `/job/admin/scheduler`). I comandi ammessi all'inizio sono `inspire`,
`auth:clear-resets`, `cache:prune-stale-tags`, `backup:monitor` e `health:check`; l'elenco lo cambia chi gestisce il server.
Con un altro comando la riga mostra «non viene eseguita: comando non ammesso». Anche le opzioni sono chiuse: si possono
usare solo quelle proprie del comando scelto; le opzioni globali di Artisan (per esempio `--env`, che sposterebbe
l'esecuzione su un altro ambiente) non compaiono nel modulo e una riga che le contiene viene saltata. La schermata qui sopra è precedente a questa
modifica (#1365): il testo in cima alla pagina ora è diverso.

Per vedere le esecuzioni apri la riga con **Dettaglio**: compaiono se è accesa la registrazione dei successi o degli
errori. Un errore comincia con `[exit …]`. Per fermare una riga la si elimina: non c'è un interruttore.

### Creare un'attività pianificata

![Modulo Crea attività pianificata con comando, espressione cron, webhook, email e interruttori](assets/job-admin-schedules-create.webp)

*Figura: modulo di creazione di una attività pianificata — schermata reale del 28 dicembre 2026 (`/job/admin/schedules/create`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

1. Premi **Crea attività pianificata**.
2. Scegli il **Comando** (obbligatorio) fra quelli ammessi: argomenti e opzioni compaiono dopo la scelta.
3. Scrivi l'**Espressione cron** (obbligatoria), per esempio `0 3 * * *` per ogni notte alle 3. Se non è valida, il
   modulo non si salva.
4. Premi **Salva**: la riga nasce attiva e parte al primo orario utile.

Webhook, invio dell'esito per email e file di log compaiono nel modulo ma **non sono ancora realizzati**: non hanno effetto.

## Importazioni e righe scartate

Rotte: `/job/admin/imports` e `/job/admin/failed-import-rows`.

![Elenco delle importazioni con file, autore, esito, righe importate sul totale e righe scartate](assets/job-admin-imports.webp)

*Figura: elenco delle importazioni — schermata reale del 28 dicembre 2026 (`/job/admin/imports`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Ogni riga è un file importato. «Conclusa con righe scartate» significa che una parte dei dati non è entrata: la freccia
verso il basso, sulla riga, scarica le righe scartate (il file viene dato solo a chi ha lanciato l'importazione).

![Elenco delle righe scartate con il motivo dello scarto e i dati della riga](assets/job-admin-failed-import-rows.webp)

*Figura: righe scartate dalle importazioni — schermata reale del 28 dicembre 2026 (`/job/admin/failed-import-rows`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

**Righe scartate** mostra il motivo e i dati di ogni riga. Contengono dati personali: trattale come riservate. Per
recuperarle correggi il file e importalo di nuovo dalla pagina da cui era partito.

**Esportazioni** (`/job/admin/exports`) elenca nello stesso modo i file esportati; non è illustrata.

## Impostazioni

Rotta: `/job/admin/setting` (solo `super-admin`).

![Impostazioni del worker: tentativi per job, durata massima e attesa a coda vuota](assets/job-admin-setting.webp)

*Figura: impostazioni del worker — schermata reale del 28 dicembre 2026 (`/job/admin/setting`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

| Campo | Limiti | A cosa serve |
|---|---|---|
| Tentativi per job | 1–20 | Dopo l'ultimo tentativo il job finisce tra i falliti |
| Durata massima di un job (secondi) | 1–3600 | Deve restare sotto il `retry_after` della coda, altrimenti lo stesso job parte due volte |
| Attesa a coda vuota (secondi) | 1–60 | Pausa del worker quando non c'è nulla da fare |

Valgono per il worker avviato sul server con `worker:check`: uno già in esecuzione non cambia finché non viene riavviato.

## Se qualcosa non va

Esempio con dati finti: un file da scaricare non arriva.

1. Guarda nella dashboard quanti job sono in attesa e quanti falliti.
2. Se ci sono falliti, apri **Job falliti** e leggi l'errore prima di premere qualsiasi pulsante.
3. Risolta la causa, riprova quel job. **Riprova tutti** rilancia anche quelli falliti per altri motivi.

- **Coda vuota ma il lavoro non c'è**: è fallito, oppure l'applicazione non l'ha mai messo in coda.
- **Tutto fermo e nessun fallito**: il worker può essere spento. Avvisa chi gestisce il server: rilanciare non serve.
- **Lo stesso lavoro parte due volte**: cerca un rilancio già fatto.
- **Hai eliminato un job fallito**: da qui non riparte più, va richiesto di nuovo dalla pagina che lo aveva creato.

## Tastiera, zoom e telefono

Il pannello deve potersi usare anche solo con **Tab** e **Invio** e con lo zoom del browser (Ctrl e +). Se un
pulsante non si raggiunge o non si legge, segnala pagina e passo: è un difetto da correggere, non un tuo errore.

## Riferimenti per gli agenti AI

@see laravel/Modules/Job/app/Filament/Pages
@see laravel/Modules/Job/app/Filament/Resources
@see laravel/Modules/Job/app/Filament/Widgets/JobStatusWidget.php
@see laravel/Modules/Job/app/Actions/Console/GetJobStatusCommandsAction.php
