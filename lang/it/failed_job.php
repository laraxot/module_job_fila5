<?php

declare(strict_types=1);

return [
    'pages' => 'Pagine',
    'widgets' => 'Widgets',
    'navigation' => [
        'name' => 'Job falliti',
        'plural' => 'Job falliti',
        'group' => [
            'name' => 'Coda',
            'description' => 'Gestione e recupero dei job falliti',
        ],
        'label' => 'Job falliti',
        'sort' => 30,
        'icon' => 'job-failed-job',
    ],
    'model' => [
        'label' => 'Job Fallito',
        'plural' => [
            'label' => 'Job falliti',
        ],
    ],
    'fields' => [
        'id' => [
            'label' => 'ID',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'uuid' => [
            'label' => 'UUID',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'connection' => [
            'label' => 'Connessione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'queue' => [
            'label' => 'Coda',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'payload' => [
            'label' => 'Payload',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'exception' => [
            'label' => 'Eccezione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'failed_at' => [
            'label' => 'Fallito il',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'attempts' => [
            'label' => 'Tentativi',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'max_attempts' => [
            'label' => 'Tentativi Massimi',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'status' => [
            'label' => 'Stato',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Creato il',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'toggleColumns' => [
            'label' => 'Colonne',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'reorderRecords' => [
            'label' => 'Riordina',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'retry' => [
            'label' => 'Riprova',
            'modal' => [
                'heading' => 'Riprova Job',
                'description' => 'Vuoi riprovare ad eseguire questo job?',
            ],
            'messages' => [
                'success' => 'Job riavviato con successo',
            ],
        ],
        'retry_all' => [
            'label' => 'Riprova Tutti',
            'modal' => [
                'heading' => 'Riprova Tutti i Job',
                'description' => 'Vuoi riprovare tutti i job falliti?',
            ],
            'messages' => [
                'success' => 'Job riavviati con successo',
            ],
        ],
        'delete' => [
            'label' => 'Elimina',
            'modal' => [
                'heading' => 'Elimina job',
                'description' => 'Sei sicuro di voler eliminare questo job fallito?',
            ],
            'messages' => [
                'success' => 'Job eliminato con successo',
            ],
        ],
        'delete_all' => [
            'label' => 'Elimina tutti',
            'modal' => [
                'heading' => 'Elimina tutti i job',
                'description' => 'Sei sicuro di voler eliminare tutti i job falliti?',
            ],
            'messages' => [
                'success' => 'Job eliminati con successo',
            ],
        ],
        'clear' => [
            'label' => 'Pulisci Tutto',
            'modal' => [
                'heading' => 'Pulisci Job falliti',
                'description' => 'Sei sicuro di voler eliminare tutti i job falliti?',
            ],
            'messages' => [
                'success' => 'Job falliti eliminati con successo',
            ],
        ],
        'reorderRecords' => [
            'icon' => 'reorderRecords',
        ],
        'cancel' => [
            'icon' => 'cancel',
            'label' => 'Annulla',
        ],
        'openColumnManager' => [
            'tooltip' => 'openColumnManager',
            'icon' => 'openColumnManager',
            'label' => 'Colonne',
        ],
        'submit' => [
            'icon' => 'submit',
            'label' => 'Conferma',
        ],
        'applyTableColumnManager' => [
            'label' => 'Applica colonne',
        ],
        'resetColumnManager' => [
            'label' => 'Reimposta',
        ],
    ],
    'messages' => [
        'no_failed_jobs' => 'Nessun job fallito',
        'retry_success' => 'Job riavviato con successo',
        'retry_all_success' => 'Tutti i job sono stati riavviati con successo',
        'delete_success' => 'Job eliminato con successo',
        'delete_all_success' => 'Tutti i job sono stati eliminati con successo',
        'clear_success' => 'Job falliti eliminati con successo',
        'max_attempts_exceeded' => 'Il job ha superato il numero massimo di tentativi',
        'job_not_found' => 'Job non trovato',
        'invalid_payload' => 'Payload non valido',
    ],
    'statuses' => [
        'pending' => 'In Attesa',
        'processing' => 'In Elaborazione',
        'failed' => 'Fallito',
        'completed' => 'Completato',
        'cancelled' => 'Annullato',
        'max_attempts' => 'Tentativi Massimi Superati',
    ],
    'error_types' => [
        'max_attempts' => 'Tentativi Massimi Superati',
        'timeout' => 'Timeout',
        'memory_limit' => 'Limite Memoria Superato',
        'connection' => 'Errore di Connessione',
        'queue' => 'Errore di Coda',
        'payload' => 'Errore nel Payload',
        'system' => 'Errore di Sistema',
    ],
    'plural' => [
        'model' => [
            'label' => 'Job falliti',
        ],
        'label' => 'Job falliti',
        'sort' => 93,
        'icon' => 'job-failed-job',
    ],
    'label' => 'Job fallito',
    'plural_label' => 'Job falliti',
];
