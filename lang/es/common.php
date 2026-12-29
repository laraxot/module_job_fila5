<?php

declare(strict_types=1);

return [
    'actions' => [
        'start_stop' => [
            'label' => 'Iniciar/Detener',
        ],
    ],
    'fields' => [
        'time' => [
            'label' => 'Tiempo',
        ],
    ],
    // Sola lettura (#1332): nessun processo avviato dal browser.
    'queue_workers' => [
        'heading' => 'Workers de la cola',
        'server_managed' => 'Los workers de la cola se inician y se detienen en el servidor (supervisor o systemd). Desde aquí solo puedes comprobar el worker y, tras confirmar, iniciarlo si está parado.',
    ],
];
