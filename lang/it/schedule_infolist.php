<?php

declare(strict_types=1);

return [
    'fields' => [
        'command' => ['label' => 'Comando'],
        'command_custom' => ['label' => 'Comando personalizzato'],
        'params' => ['label' => 'Parametri'],
        'options' => ['label' => 'Opzioni'],
        'options_with_value' => ['label' => 'Opzioni con valore'],
        'expression' => ['label' => 'Espressione'],
        'even_in_maintenance_mode' => ['label' => 'Anche in manutenzione'],
        'without_overlapping' => ['label' => 'Senza sovrapposizioni'],
        'on_one_server' => ['label' => 'Su un solo server'],
        'webhook_before' => ['label' => 'Webhook prima dell\'avvio'],
        'webhook_after' => ['label' => 'Webhook al termine'],
        'email_output' => ['label' => 'Invia l\'output per email'],
        'sendmail_error' => ['label' => 'Invia un\'email in caso di errore'],
        'sendmail_success' => ['label' => 'Invia un\'email in caso di successo'],
        'log_success' => ['label' => 'Registra le esecuzioni riuscite'],
        'log_error' => ['label' => 'Registra gli errori'],
        'status' => ['label' => 'Stato'],
        'run_in_background' => ['label' => 'Esegui in background'],
        'log_filename' => ['label' => 'Nome del file di log'],
        'environments' => ['label' => 'Ambienti'],
    ],
];
