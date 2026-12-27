<?php

declare(strict_types=1);

return [
    'commands' => [
        'queue_clear' => 'Svuota la coda: cancella tutti i job in attesa',
        'queue_failed' => 'Elenca i job falliti',
        'queue_flush' => 'Cancella tutti i job falliti',
        'queue_restart' => 'Riavvia i worker dopo il job in corso',
        'queue_retry_all' => 'Rimetti in coda tutti i job falliti',
        'worker_check' => 'Controlla il worker: se non risulta attivo lo avvia',
        'route_list' => 'Elenca le rotte dell\'applicazione',
        'queue_prune_batches' => 'Elimina i batch più vecchi di 24 ore',
        'queue_prune_failed' => 'Elimina i job falliti più vecchi di 24 ore',
    ],
    'confirm' => 'Il comando cancella dati e non si può annullare. Continuare?',
    'output' => 'Risultato del comando',
    'commands_heading' => 'Comandi delle code',
    'navigation' => [
        'name' => 'Stato Jobs',
        'plural' => 'Stati Jobs',
        'group' => [
            'name' => 'Sistema',
            'description' => 'Monitoraggio dello stato dei jobs',
        ],
        'label' => 'Stato Jobs',
        'sort' => 73,
        'icon' => 'job-status-animated',
    ],
    'fields' => [
        'name' => [
            'label' => 'Nome',
            'tooltip' => 'Nome del job monitorato',
            'placeholder' => 'Inserisci nome del job',
            'helper_text' => '',
            'description' => '',
        ],
        'guard_name' => [
            'label' => 'Guard',
            'tooltip' => 'Guard associato al job',
            'placeholder' => 'Seleziona guard',
            'helper_text' => '',
            'description' => '',
        ],
        'permissions' => [
            'label' => 'Permessi',
            'tooltip' => 'Permessi associati al job',
            'placeholder' => 'Seleziona permessi',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
            'tooltip' => 'Data dell\'ultimo aggiornamento dello stato del job',
            'placeholder' => 'Data di aggiornamento',
            'helper_text' => '',
            'description' => '',
        ],
        'first_name' => [
            'label' => 'Nome',
            'tooltip' => 'Nome dell\'utente che ha creato o gestisce il job',
            'placeholder' => 'Nome responsabile',
            'helper_text' => '',
            'description' => '',
        ],
        'last_name' => [
            'label' => 'Cognome',
            'tooltip' => 'Cognome dell\'utente che ha creato o gestisce il job',
            'placeholder' => 'Cognome responsabile',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'start' => [
            'label' => 'Avvia',
            'modal' => [
                'heading' => 'Avvia Job Status',
                'description' => 'Vuoi avviare il monitoraggio per questo job?',
            ],
            'messages' => [
                'success' => 'Monitoraggio avviato con successo',
            ],
            'icon' => 'play',
            'color' => 'primary',
        ],
        'pause' => [
            'label' => 'Pausa',
            'modal' => [
                'heading' => 'Pausa Job Status',
                'description' => 'Vuoi mettere in pausa il monitoraggio di questo job?',
            ],
            'messages' => [
                'success' => 'Monitoraggio messo in pausa con successo',
            ],
            'icon' => 'pause',
            'color' => 'warning',
        ],
        'resume' => [
            'label' => 'Riprendi',
            'modal' => [
                'heading' => 'Riprendi Job Status',
                'description' => 'Vuoi riprendere il monitoraggio di questo job?',
            ],
            'messages' => [
                'success' => 'Monitoraggio ripreso con successo',
            ],
            'icon' => 'redo',
            'color' => 'success',
        ],
        'stop' => [
            'label' => 'Ferma',
            'modal' => [
                'heading' => 'Ferma Job Status',
                'description' => 'Sei sicuro di voler fermare il monitoraggio di questo job?',
            ],
            'messages' => [
                'success' => 'Monitoraggio fermato con successo',
            ],
            'icon' => 'stop',
            'color' => 'danger',
        ],
        'export' => [
            'label' => 'Esporta',
            'modal' => [
                'heading' => 'Esporta Dati Job Status',
                'description' => 'Seleziona il formato per esportare i dati del job',
            ],
            'messages' => [
                'success' => 'Dati esportati con successo',
            ],
            'icon' => 'download',
            'color' => 'info',
        ],
        'label' => 'Stato Jobs',
        'sort' => 73,
        'icon' => 'job-status-animated',
    ],
    'messages' => [
        'no_jobs' => 'Nessun job monitorato al momento',
        'job_started' => 'Monitoraggio del job avviato',
        'job_paused' => 'Monitoraggio del job messo in pausa',
        'job_resumed' => 'Monitoraggio del job ripreso',
        'job_stopped' => 'Monitoraggio del job fermato',
        'job_exported' => 'Dati esportati correttamente',
    ],
    'title' => 'Code: configurazione e comandi',
    'label' => 'Job Status',
    'plural_label' => 'Job Status (Plurale)',
    'widget' => [
        'heading' => 'Stato dei job',
        'queue_connection' => 'Connessione queue',
        'dummy_action' => '1000 azioni di prova',
    ],
    'config' => [
        'connection' => 'Connessione',
        'failed' => 'Job falliti',
        'batches' => 'Lotti',
        'retry_after' => 'Riprova dopo',
        'retry_after_hint' => 'Un job bloccato torna in coda dopo questo tempo',
        'driver_hints' => [
            'sync' => 'Sincrona: i job girano subito, nessun worker',
            'database' => 'Coda nel database: serve un worker attivo',
            'redis' => 'Coda su Redis: serve un worker attivo',
            'sqs' => 'Coda su Amazon SQS: serve un worker attivo',
        ],
    ],
    'commands_description' => 'I comandi rossi cancellano dati e chiedono conferma. Il risultato compare qui sotto.',
    'groups' => [
        'safe' => 'Manutenzione',
        'danger' => 'Pulizia: cancellano dati',
    ],
];
