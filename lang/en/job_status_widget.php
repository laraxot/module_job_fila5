<?php

declare(strict_types=1);

return [
    'sections' => [
        'status' => [
            'title' => 'Job status',
        ],
    ],
    'fields' => [
        'connection' => [
            'label' => 'Queue connection', 'helper_text' => 'Changing it rewrites QUEUE_CONNECTION in the .env file on the server.',
        ],
    ],
    'actions' => [
        'dummy' => [
            'label' => 'Queue 1000 test jobs', 'confirm' => 'This queues 1000 test jobs that do nothing. Continue?',
        ],
    ],
    'counters' => ['jobs' => 'Queued jobs', 'failed_jobs' => 'Failed jobs', 'batches' => 'Job batches'],
];
