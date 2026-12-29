<?php

declare(strict_types=1);

return [
    'sections' => [
        'status' => [
            'title' => 'Job-Status',
        ],
    ],
    'fields' => [
        'connection' => [
            'label' => 'Warteschlangen-Verbindung', 'helper_text' => 'Eine Änderung überschreibt QUEUE_CONNECTION in der .env-Datei des Servers.',
        ],
    ],
    'actions' => [
        'dummy' => [
            'label' => '1000 Test-Jobs einreihen', 'confirm' => 'Es werden 1000 Test-Jobs eingereiht, die nichts tun. Fortfahren?',
        ],
    ],
    'counters' => ['jobs' => 'Jobs in der Warteschlange', 'failed_jobs' => 'Fehlgeschlagene Jobs', 'batches' => 'Job-Batches'],
];
