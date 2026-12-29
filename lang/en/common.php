<?php

declare(strict_types=1);

return [
    'actions' => [
        'start_stop' => [
            'label' => 'Start/Stop',
        ],
    ],
    'fields' => [
        'time' => [
            'label' => 'Time',
        ],
    ],
    // Sola lettura (#1332): nessun processo avviato dal browser.
    'queue_workers' => [
        'heading' => 'Queue workers',
        'server_managed' => 'Queue workers are started and stopped on the server (supervisor or systemd). From here you can only check the worker and, after confirming, start it if it is not running.',
    ],
];
