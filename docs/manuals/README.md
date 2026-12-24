# Manuali Job — indice

Scopo: monitorare code Laravel, job falliti e batch, import/export
e scheduler di task su database. Pannello `job/admin`.

Tipi di utente:
- Utente normale: non interagisce con il modulo. Vedi [user.md](user.md).
- Admin: monitora e gestisce code e pianificazioni. Vedi [admin.md](admin.md).
- Superadmin: nessuna funzione aggiuntiva nel modulo.
  Vedi [superadmin.md](superadmin.md).

Accesso: il modulo non definisce ruoli propri nel codice verificato
(nessuna cartella `app/Policies`, nessun riferimento a superadmin):
chi entra nel pannello `admin` lo decide la base ospitante con il
modulo User. Admin e superadmin qui sono quindi i ruoli della base,
non permessi inventati dal modulo.

Screenshot reali in repo: `docs/manuals/assets/job-admin-*.webp`
(login, dashboard, jobs, failed-jobs, job-batches, job-managers,
job-monitor, schedules, schedules-create, setting) con manifesto
`screenshots.json`, catturati il 2026-12-01 su istanza di prova con
liste vuote: lo stato «Nessun risultato» è reale.
