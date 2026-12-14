<?php

declare(strict_types=1);

return [
    'table' => [
        'description' => 'La coda dei lavori in background (connessione database), nell\'ordine in cui un worker li prende: in alto il prossimo. Si aggiorna ogni 10 secondi. I job falliti non stanno qui ma in «Jobs Falliti».',
        'empty_heading' => 'La coda è vuota',
        'empty_description' => 'Nessun job in attesa o in esecuzione in questo momento.',
    ],
    'states' => [
        'running' => 'In esecuzione',
        'expired' => 'Da riprendere',
        'expired_hint' => 'Preso da un worker oltre :seconds secondi fa e mai chiuso: il prossimo worker lo riprende come nuovo tentativo.',
        'waiting' => 'In attesa',
        'delayed' => 'Programmato',
    ],
    'fields' => [
        'id' => ['label' => 'ID'],
        'state' => ['label' => 'Stato'],
        'job' => ['label' => 'Job → per chi'],
        'queue' => ['label' => 'Coda'],
        'attempts' => [
            'label' => 'Tentativi',
            'max' => 'massimo :max',
        ],
        'status' => [
            'label' => 'status',
        ],
    ],
    'actions' => [
        'layout' => [
            'label' => 'layout',
        ],
        'view' => [
            'label' => 'view',
        ],
        'delete' => [
            'label' => 'delete',
        ],
    ],
];
