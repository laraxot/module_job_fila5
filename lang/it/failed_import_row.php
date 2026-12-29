<?php

declare(strict_types=1);

return [
    'pages' => 'Pagine',
    'widgets' => 'Widgets',
    'navigation' => [
        'name' => 'Job Import Falliti',
        'plural' => 'Job Import Falliti',
        'group' => [
            'name' => 'Importazioni ed esportazioni',
            'description' => 'Gestione e recupero dei job falliti',
        ],
        'label' => 'Righe scartate',
        'sort' => 91,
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
                'error' => 'Errore durante il riavvio del job',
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
                'error' => 'Errore durante il riavvio dei job',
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
                'error' => 'Errore durante l\'eliminazione del job',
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
                'error' => 'Errore durante l\'eliminazione dei job',
            ],
        ],
        'clear' => [
            'label' => 'Pulisci Tutto',
            'modal' => [
                'heading' => 'Pulisci Job falliti',
                'description' => 'Sei sicuro di voler eliminare tutti i job falliti?',
            ],
            'messages' => [
                'success' => 'Job puliti con successo',
                'error' => 'Errore durante la pulizia dei job',
            ],
        ],
        'create' => [
            'label' => 'Nuovo',
        ],
        'applyTableColumnManager' => [
            'label' => 'Applica colonne',
        ],
        'openColumnManager' => [
            'label' => 'Colonne',
        ],
        'resetColumnManager' => [
            'label' => 'Reimposta',
        ],
    ],
    'messages' => [
        'no_jobs' => 'Nessun job fallito trovato',
        'import_success' => 'Importazione completata con successo',
        'import_error' => 'Errore durante l\'importazione',
        'row_error' => 'Errore nella riga :row: :error',
    ],
    'status' => [
        'pending' => 'In attesa',
        'processing' => 'In elaborazione',
        'failed' => 'Fallito',
        'completed' => 'Completato',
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
            'label' => 'failed job.plural.model',
        ],
        'label' => 'Job falliti',
        'sort' => 93,
        'icon' => 'job-failed-job',
    ],
    'label' => 'Riga scartata',
    'plural_label' => 'Righe scartate',
];
