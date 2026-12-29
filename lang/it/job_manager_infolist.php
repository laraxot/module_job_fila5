<?php

declare(strict_types=1);

return [
    'fields' => [
        'job_id' => ['label' => 'ID del job'],
        'name' => ['label' => 'Nome'],
        'queue' => ['label' => 'Coda'],
        'started_at' => ['label' => 'Iniziato il'],
        'finished_at' => ['label' => 'Terminato il'],
        'failed' => ['label' => 'Falliti'],
        'attempt' => ['label' => 'Tentativo'],
        'progress' => ['label' => 'Avanzamento'],
        'exception_message' => ['label' => 'Messaggio dell\'eccezione'],
    ],
];
