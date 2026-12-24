# Job — manuale admin

Scopo: accorgersi subito se i lavori in background si fermano e
capire perché.

Accesso: pannello `job/admin`.

Operazioni (risorse e pagine reali):
1. Dashboard e JobMonitor/JobStatus: stato worker e code
   (widget JobStatusWidget, QueueOverviewWidget, QueueListenWidget).
2. Job (JobResource) e JobsWaiting: cosa è in coda e da quanto.
3. Job falliti (FailedJobResource): apri il dettaglio, leggi
   l'errore prima di qualsiasi rilancio.
4. Batch (JobBatchResource): avanzamento dei lavori a lotti.
5. Import/Export (ImportResource, ExportResource,
   FailedImportRowResource): esiti e righe scartate.
6. Pianificazioni (ScheduleResource, pagina Scheduler): task su
   database, storico esecuzioni; crea/modifica con cautela.
7. JobManager e SettingPage: gestori e impostazioni esposte.

Cosa non puoi fare: correggere il codice di un job dal pannello;
un rilancio senza aver capito l'errore ripete il fallimento.

Errori frequenti: worker fermo scambiato per coda vuota; schedule
duplicata dopo una modifica.

Screenshot reali: `assets/job-admin-dashboard.webp`,
`job-admin-jobs.webp`, `job-admin-failed-jobs.webp`,
`job-admin-job-batches.webp`, `job-admin-job-monitor.webp`,
`job-admin-schedules.webp`, `job-admin-schedules-create.webp`,
`job-admin-setting.webp`. Da catturare: dettaglio job fallito con
errore (admin, job sintetico fallito) e storico schedule con
esecuzione riuscita e una fallita.
