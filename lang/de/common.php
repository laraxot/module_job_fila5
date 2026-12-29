<?php

declare(strict_types=1);

return [
    'actions' => [
        'start_stop' => [
            'label' => 'Start/Stopp',
        ],
    ],
    'fields' => [
        'time' => [
            'label' => 'Zeit',
        ],
    ],
    // Sola lettura (#1332): nessun processo avviato dal browser.
    'queue_workers' => [
        'heading' => 'Queue-Worker',
        'server_managed' => 'Queue-Worker werden auf dem Server (supervisor oder systemd) gestartet und gestoppt. Hier können Sie den Worker nur prüfen und ihn nach Bestätigung starten, falls er nicht läuft.',
    ],
];
