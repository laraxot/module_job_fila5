<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'N.',
        ],
        'created_at' => [
            'label' => 'Scartata',
        ],
        'import' => [
            'label' => 'Importazione → dati',
        ],
        'validation_error' => [
            'label' => 'Motivo',
        ],
        'data' => [
            'label' => 'Dati della riga',
        ],
    ],
    'system_error' => 'Errore di sistema, non di validazione: il dettaglio è nel log dell\'applicazione',
    'import_missing' => 'Importazione n. :id non più presente',
    'actions' => [
        'view' => [
            'label' => 'Dettaglio',
        ],
        'delete' => [
            'label' => 'Elimina',
        ],
        'layout' => [
            'label' => 'Vista',
        ],
        'edit' => [
            'label' => 'Modifica',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessuna riga di import fallita',
        'empty_description' => 'Non ci sono righe fallite da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'validation_error' => [
            'label' => 'Con errore di validazione',
        ],
    ],
];
