<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Pianificazione',
        'plural' => 'Pianificazione',
        'group' => [
            'name' => 'Pianificazione',
            'description' => 'Comandi pianificati, scheduler e coda',
        ],
        'label' => 'Stato dello scheduler',
        'sort' => 80,
        'icon' => 'heroicon-o-clock',
    ],
    'title' => 'Stato dello scheduler e della coda',
    'heartbeat' => [
        'heading' => 'Lo scheduler sta girando?',
        'alive' => 'Sta girando',
        'dead' => 'Fermo',
        'last' => 'ultimo battito :at.',
        'never' => 'nessun battito registrato.',
        'fix' => 'Senza lo scheduler nessun comando pianificato parte. Sul server serve questa riga nel crontab (crontab -e):',
    ],
    'queue' => [
        'heading' => 'Coda dei lavori',
        'connection' => 'Connessione della coda: :connection.',
        'sync' => 'I lavori girano subito, dentro chi li lancia: non serve un worker.',
        'worker' => 'I lavori aspettano un worker: deve restare acceso (con supervisor o systemd) questo comando:',
        'pending' => ':count lavori in attesa',
        'failed' => ':count lavori falliti',
    ],
    'events' => [
        'heading' => 'Comandi pianificati nel codice (:count)',
        'description' => 'Quelli registrati dai moduli, nell\'ordine in cui ripartiranno. Si cambiano nel codice o nella config, non qui.',
        'command' => 'Comando',
        'expression' => 'Quando (cron)',
        'next' => 'Prossima esecuzione',
        'options' => 'Opzioni',
        'without_overlapping' => 'mai due insieme',
        'one_server' => 'un solo server',
    ],
];
