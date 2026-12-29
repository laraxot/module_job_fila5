# Job — manuale admin

Scopo: accorgersi subito se i lavori in background si fermano e
capire perché, prima di rilanciarli.

Accesso: pannello `job/admin`, con ruolo `job::admin` o
`super-admin` (policy in `app/Models/Policies/`, assegnazione dei
ruoli nel modulo User).

## Operazioni

1. **Dashboard** (`/job/admin`): panoramica delle code
   (`QueueOverviewWidget`).
2. **Job in coda** (`/job/admin/jobs`) e **Job in attesa**: cosa è in
   coda e da quanto.
3. **Job falliti** (`/job/admin/failed-jobs`): apri il dettaglio
   e leggi l'errore prima di qualsiasi rilancio. Filtra per tipo e
   data, seleziona le righe e usa «Riprova selezionati» o «Elimina
   selezionati». «Riprova tutti» ed «Elimina tutti» ignorano i
   filtri e agiscono su tutti i lavori falliti: usali solo quando
   hai capito la causa comune. Tutte chiedono conferma. Elenco e
   azioni sono del super-admin: `job::admin` vede l'elenco vuoto.
4. **Batch di job** (`/job/admin/job-batches`): avanzamento dei
   lavori a lotti; la pulizia dei batch completati chiede
   conferma.
5. **Importazioni**, **Esportazioni** e **Righe scartate**:
   esiti e righe scartate.
6. **Attività pianificate** (`/job/admin/schedules`): girano
   le righe attive con un comando ammesso, se lo scheduler del
   server è acceso. L'elenco e il dettaglio sono del
   super-admin: `job::admin` vede l'elenco vuoto.
7. **Job eseguiti** (`/job/admin/job-managers`): storico delle
   esecuzioni.

Cosa non puoi fare: correggere il codice di un job dal pannello.
Un rilancio senza aver capito l'errore ripete il fallimento.

Errori frequenti: worker fermo scambiato per coda vuota; rilancio in blocco di
errori con cause diverse.

![Elenco dei job falliti con errore, suggerimento e pulsanti Riprova tutti ed Elimina tutti](assets/job-admin-failed-jobs.webp)

*Figura: elenco dei job falliti — schermata reale del 28 dicembre 2026 (`/job/admin/failed-jobs`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Il dettaglio di ogni schermata, con le catture del 28 dicembre
2026, è in [manuale-utente.md](manuale-utente.md).

<a id="superadmin"></a>

## Job — manuale superadmin

Solo il super-admin vede e usa:

- **Comandi della coda** (`/job/admin/job-status`): pulsanti per i soli comandi in elenco chiuso
  (`queue:clear`, `queue:failed`, `queue:flush`,
  `queue:prune-batches`, `queue:prune-failed`, `queue:restart`,
  `queue:retry all`, `route:list`); quelli che
  cancellano dati chiedono conferma. Non si possono eseguire
  comandi arbitrari dal pannello.
- **Stato dello scheduler** (`/job/admin/scheduler`) e
  **Monitoraggio della coda** (`/job/admin/job-monitor`): aprirle
  non avvia processi. Cambiare la connessione della coda riscrive
  il file `.env`, senza conferma.
- **Impostazioni** (`/job/admin/setting`): tentativi per job
  (1–20), durata massima in secondi (1–3600) e attesa a coda
  vuota in secondi (1–60), usati dal
  worker quando `worker:check` lo avvia sul server.

Fuori dal pannello restano: processi worker e scheduler sul
server, assegnazione dei ruoli (modulo User) e conservazione di
lavori falliti e storici.

Ultima verifica: 28 dicembre 2026.
