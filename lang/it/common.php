<?php

declare(strict_types=1);

return [
    'actions' => [
        'start_stop' => [
            'label' => 'Avvia/Ferma',
        ],
    ],
    'fields' => [
        'time' => [
            'label' => 'Tempo',
        ],
    ],
    // Sola lettura (#1332): nessun processo avviato dal browser.
    'queue_workers' => [
        'heading' => 'Worker della coda',
        'server_managed' => 'I worker della coda si avviano e si fermano sul server (supervisor o systemd). Da qui si può solo controllare il worker e, dopo conferma, avviarlo se risulta fermo.',
    ],
];
