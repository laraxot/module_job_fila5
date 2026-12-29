<?php

declare(strict_types=1);

return [
    'table' => [
        'description' => 'Le righe attive vengono eseguite all’orario indicato se il comando è fra quelli ammessi e se lo scheduler del server è acceso: controllalo in «Stato dello scheduler», dove trovi anche i comandi pianificati dai moduli.',
        'empty_heading' => 'Nessuna pianificazione a database',
        'empty_description' => 'I comandi pianificati dai moduli sono nella pagina «Stato dello scheduler».',
    ],
    'states' => [
        'active' => 'Attiva',
        'inactive' => 'Disattivata',
        'trashed' => 'Nel cestino',
    ],
    'flags' => [
        'without_overlapping' => 'senza sovrapposizioni',
        'on_one_server' => 'un solo server',
        'run_in_background' => 'in background',
        'even_in_maintenance_mode' => 'anche in manutenzione',
    ],
    'fields' => [
        'id' => ['label' => 'ID'],
        'status' => ['label' => 'Stato'],
        'command' => ['label' => 'Comando e argomenti'],
        'expression' => [
            'label' => 'Quando (cron)',
            'next' => 'prossima corrispondenza: :date',
            'invalid' => 'espressione cron non valida',
            'not_allowed' => 'non viene eseguita: comando non ammesso',
        ],
        'environments' => [
            'label' => 'Ambienti',
            'all' => 'tutti',
        ],
        'flags' => ['label' => 'Opzioni'],
        'created_at' => ['label' => 'Creata il'],
        'updated_at' => ['label' => 'Modificata'],
    ],
    'actions' => [
        'create' => ['label' => 'Crea attività pianificata'],
        'scheduler' => ['label' => 'Apri lo stato dello scheduler'],
        'layout' => ['label' => 'Vista'],
        'edit' => ['label' => 'Modifica'],
        'restore' => ['label' => 'Ripristina'],
        'delete' => ['label' => 'Elimina'],
        'forceDelete' => ['label' => 'Elimina definitivamente'],
        'view' => ['label' => 'Dettaglio'],
    ],
];
