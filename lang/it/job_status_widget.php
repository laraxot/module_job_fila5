<?php

declare(strict_types=1);

return [
    'sections' => [
        'status' => [
            'title' => 'Stato della coda',
        ],
    ],
    'fields' => [
        'connection' => [
            'label' => 'Connessione della coda', 'helper_text' => 'Cambiarla riscrive QUEUE_CONNECTION nel file .env del server.',
        ],
    ],
    'actions' => [
        'dummy' => [
            'label' => 'Metti in coda 1000 job di prova', 'confirm' => 'Mette in coda 1000 job di prova che non fanno nulla. Procedere?',
        ],
    ],
    'counters' => ['jobs' => 'Job in coda', 'failed_jobs' => 'Job falliti', 'batches' => 'Batch di job'],
];
