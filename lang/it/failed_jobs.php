<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => ['label' => 'ID'],
        'connection' => ['label' => 'Connessione'],
        'queue' => ['label' => 'Coda'],
        'failed_at' => ['label' => 'Fallito'],
        'uuid' => ['label' => 'UUID'],
        'payload' => ['label' => 'Payload'],
        'exception' => ['label' => 'Eccezione'],
        'job' => ['label' => 'Job → per chi'],
        'error' => ['label' => 'Errore e cosa fare'],
        'exception_class' => ['label' => 'Tipo'],
    ],
    'actions' => [
        'retry' => [
            'label' => 'Riprova',
            'tooltip' => 'Rimetti in coda questo job',
            'confirm' => 'Il job torna in coda e viene rieseguito. Ha senso solo se la causa è stata corretta.',
            'done' => 'Job rimesso in coda',
        ],
        'retry_all' => [
            'label' => 'Riprova tutti',
            'confirm' => 'Tutti i job falliti tornano in coda. Ha senso solo se le cause sono state corrette.',
            'done' => 'Tutti i job falliti sono stati rimessi in coda',
        ],
        'delete_all' => [
            'label' => 'Elimina tutti',
            'confirm' => 'I job falliti vengono cancellati e non si possono più riprovare.',
            'done' => 'Job falliti eliminati',
        ],
        'uuid' => [
            'label' => 'uuid',
        ],
        'payload' => [
            'label' => 'payload',
        ],
        'exception' => [
            'label' => 'exception',
        ],
    ],
    'actions' => [
        'retry_all' => [
            'label' => 'retry_all',
        ],
        'delete_all' => [
            'label' => 'delete_all',
        ],
        'view' => [
            'label' => 'view',
        ],
        'edit' => [
            'label' => 'edit',
        ],
        'delete' => [
            'label' => 'delete',
        ],
    ],
];
