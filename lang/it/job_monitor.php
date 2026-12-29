<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Monitor Job',
        'plural' => 'Monitor Job',
        'group' => [
            'name' => 'Coda',
            'description' => 'Gestione e monitoraggio dei job di sistema',
        ],
        'label' => 'Monitoraggio della coda',
        'sort' => 60,
        'icon' => 'job-monitor-animated',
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
            'tooltip' => 'Data dell\'ultimo aggiornamento del job monitorato',
            'placeholder' => 'Data di aggiornamento',
            'helper_text' => '',
            'description' => '',
        ],
        'first_name' => [
            'label' => 'Nome',
            'tooltip' => 'Nome dell\'utente che gestisce il job',
            'placeholder' => 'Nome del responsabile',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'start' => [
            'label' => 'Avvia',
            'modal' => [
                'heading' => 'Avvia Job Monitor',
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
                'heading' => 'Pausa Job Monitor',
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
                'heading' => 'Riprendi Job Monitor',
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
                'heading' => 'Ferma Job Monitor',
                'description' => 'Sei sicuro di voler fermare il monitoraggio di questo job?',
            ],
            'messages' => [
                'success' => 'Monitoraggio fermato con successo',
            ],
            'icon' => 'stop',
            'color' => 'danger',
        ],
        'retry' => 'Riprova',
        'retry_all' => 'Riprova tutti',
        'view_all' => 'Vedi tutti',
        'view_all_runs' => 'Vedi tutte',
    ],
    'messages' => [
        'no_jobs' => 'Nessun job monitorato al momento',
        'job_started' => 'Monitoraggio del job avviato',
        'job_paused' => 'Monitoraggio del job messo in pausa',
        'job_resumed' => 'Monitoraggio del job ripreso',
        'job_stopped' => 'Monitoraggio del job fermato',
    ],
    'title' => 'Monitoraggio della coda',
    'label' => 'Job Monitor',
    'plural_label' => 'Job Monitor (Plurale)',
    'stats' => [
        'waiting' => [
            'label' => 'In coda',
            'description' => ':running in esecuzione',
        ],
        'failed' => [
            'label' => 'Job falliti',
            'some' => 'Da controllare e riprovare',
            'none' => 'Nessun errore',
        ],
        'runs' => [
            'label' => 'Esecuzioni (24 ore)',
            'description' => ':succeeded riuscite · :failed fallite',
        ],
        'batches' => [
            'label' => 'Lotti in corso',
            'description' => 'Con job falliti: :failing',
        ],
    ],
    'failed' => [
        'heading' => 'Ultimi job falliti',
        'empty' => 'Nessun job fallito',
    ],
    'runs' => [
        'heading' => 'Ultime esecuzioni',
        'empty' => 'Nessuna esecuzione registrata',
        'empty_description' => 'Le esecuzioni compaiono qui quando un worker elabora i job della coda.',
    ],
    'columns' => [
        'job' => 'Job',
        'queue' => 'Coda',
        'error' => 'Errore',
        'failed_at' => 'Fallito',
        'status' => 'Esito',
        'started_at' => 'Partito',
        'duration' => 'Durata',
    ],
];
