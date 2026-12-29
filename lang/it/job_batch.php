<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Job Batch',
        'plural' => 'Job Batches',
        'group' => [
            'name' => 'Coda',
            'description' => 'Gestione dei processi in background',
        ],
        'label' => 'Batch di job',
        'sort' => 50,
        'icon' => 'job-batch-animated',
    ],
    'fields' => [
        'id' => [
            'label' => 'ID',
            'tooltip' => 'Identificativo unico del job batch',
            'placeholder' => 'ID del Batch',
            'helper_text' => '',
            'description' => '',
        ],
        'name' => [
            'label' => 'Nome',
            'tooltip' => 'Nome del batch di job',
            'placeholder' => 'Inserisci nome batch',
            'helper_text' => '',
            'description' => '',
        ],
        'total_jobs' => [
            'label' => 'Job totali',
            'tooltip' => 'Numero totale di job nel batch',
            'placeholder' => 'Numero di job totali',
            'helper_text' => '',
            'description' => '',
        ],
        'pending_jobs' => [
            'label' => 'Job in attesa',
            'tooltip' => 'Numero di job ancora in attesa di elaborazione',
            'placeholder' => 'Job in attesa',
            'helper_text' => '',
            'description' => '',
        ],
        'failed_jobs' => [
            'label' => 'Job falliti',
            'tooltip' => 'Numero di job che hanno fallito',
            'placeholder' => 'Job falliti',
            'helper_text' => '',
            'description' => '',
        ],
        'failed_job_ids' => [
            'label' => 'ID Job falliti',
            'tooltip' => 'Identificativo dei job che hanno fallito',
            'placeholder' => 'ID dei job falliti',
            'helper_text' => '',
            'description' => '',
        ],
        'options' => [
            'label' => 'Opzioni',
            'tooltip' => 'Opzioni di configurazione per il job batch',
            'placeholder' => 'Seleziona opzioni',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Creato il',
            'tooltip' => 'Data di creazione del job batch',
            'placeholder' => 'Data creazione',
            'helper_text' => '',
            'description' => '',
        ],
        'cancelled_at' => [
            'label' => 'Cancellato il',
            'tooltip' => 'Data di cancellazione del batch',
            'placeholder' => 'Data cancellazione',
            'helper_text' => '',
            'description' => '',
        ],
        'finished_at' => [
            'label' => 'Terminato il',
            'tooltip' => 'Data di terminazione del batch',
            'placeholder' => 'Data di terminazione',
            'helper_text' => '',
            'description' => '',
        ],
        'guard_name' => [
            'label' => 'Guard',
            'tooltip' => 'Guard a cui è associato il job batch',
            'placeholder' => 'Seleziona guard',
            'helper_text' => '',
            'description' => '',
        ],
        'permissions' => [
            'label' => 'Permessi',
            'tooltip' => 'Permessi associati al job batch',
            'placeholder' => 'Seleziona permessi',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
            'tooltip' => 'Data dell\'ultimo aggiornamento del batch',
            'placeholder' => 'Data aggiornamento',
            'helper_text' => '',
            'description' => '',
        ],
        'first_name' => [
            'label' => 'Nome',
            'tooltip' => 'Nome dell\'utente associato',
            'placeholder' => 'Inserisci nome',
            'helper_text' => '',
            'description' => '',
        ],
        'last_name' => [
            'label' => 'Cognome',
            'tooltip' => 'Cognome dell\'utente associato',
            'placeholder' => 'Inserisci cognome',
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
        'import' => [
            'label' => 'Importa',
            'modal' => [
                'heading' => 'Importa job batch',
                'description' => 'Seleziona un file XLS o CSV da caricare per importare il job batch',
            ],
            'messages' => [
                'success' => 'Importazione del job batch avviata con successo',
            ],
            'icon' => 'upload',
            'color' => 'primary',
        ],
        'export' => [
            'label' => 'Esporta',
            'modal' => [
                'heading' => 'Esporta job batch',
                'description' => 'Esporta i dati del job batch in un file',
            ],
            'messages' => [
                'success' => 'Job batch esportato con successo',
            ],
            'icon' => 'download',
            'color' => 'success',
        ],
        'retry' => [
            'label' => 'Riprova',
            'modal' => [
                'heading' => 'Riprova Job falliti',
                'description' => 'Vuoi riprovare a eseguire i job che sono falliti?',
            ],
            'messages' => [
                'success' => 'Job riavviati con successo',
            ],
            'icon' => 'redo',
            'color' => 'warning',
        ],
        'cancel' => [
            'label' => 'Cancella',
            'modal' => [
                'heading' => 'Cancella batch',
                'description' => 'Sei sicuro di voler cancellare questo job batch?',
            ],
            'messages' => [
                'success' => 'Job batch cancellato con successo',
            ],
            'icon' => 'trash',
            'color' => 'danger',
        ],
        'prune_batches' => [
            'label' => 'Pulisci batch vecchi',
        ],
        'submit' => [
            'label' => 'Conferma',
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
        'no_failed_jobs' => 'Nessun job fallito',
        'batch_cancelled' => 'Job batch cancellato',
        'batch_finished' => 'Job batch completato',
        'batch_processing' => 'Job batch in elaborazione',
    ],
    'statuses' => [
        'pending' => 'In Attesa',
        'processing' => 'In Elaborazione',
        'completed' => 'Completato',
        'failed' => 'Fallito',
        'partial' => 'Completato Parzialmente',
    ],
    'types' => [
        'csv' => 'CSV',
        'excel' => 'Excel',
        'json' => 'JSON',
        'xml' => 'XML',
    ],
    'model' => [
        'label' => 'job batch.model',
    ],
    'label' => 'Batch di job',
    'plural_label' => 'Batch di job',
];
