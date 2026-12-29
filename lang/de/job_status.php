<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Stato Jobs',
        'plural' => 'Stati Jobs',
        'group' => [
            'name' => 'Warteschlange',
            'description' => 'Monitoraggio dello stato dei jobs',
        ],
        'label' => 'Warteschlangen-Befehle',
        'sort' => 70,
        'icon' => 'job-status-animated',
    ],
    'fields' => [
        'name' => [
            'label' => 'Nome',
            'tooltip' => 'Nome del job monitorato',
            'placeholder' => 'Inserisci nome del job',
            'helper_text' => '',
            'description' => '',
        ],
        'guard_name' => [
            'label' => 'Guard',
            'tooltip' => 'Guard associato al job',
            'placeholder' => 'Seleziona guard',
            'helper_text' => '',
            'description' => '',
        ],
        'permissions' => [
            'label' => 'Permessi',
            'tooltip' => 'Permessi associati al job',
            'placeholder' => 'Seleziona permessi',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
            'tooltip' => 'Data dell\'ultimo aggiornamento dello stato del job',
            'placeholder' => 'Data di aggiornamento',
            'helper_text' => '',
            'description' => '',
        ],
        'first_name' => [
            'label' => 'Nome',
            'tooltip' => 'Nome dell\'utente che ha creato o gestisce il job',
            'placeholder' => 'Nome responsabile',
            'helper_text' => '',
            'description' => '',
        ],
        'last_name' => [
            'label' => 'Cognome',
            'tooltip' => 'Cognome dell\'utente che ha creato o gestisce il job',
            'placeholder' => 'Cognome responsabile',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'start' => [
            'label' => 'Avvia',
            'modal' => [
                'heading' => 'Avvia Job Status',
                'description' => 'Vuoi avviare il monitoraggio per questo job?',
            ],
            'messages' => [
                'success' => 'Monitoraggio avviato con successo',
            ],
            'icon' => 'play',
            'color' => 'primary',
        ],
        'pause' => [
            'label' => 'Pausa',
            'modal' => [
                'heading' => 'Pausa Job Status',
                'description' => 'Vuoi mettere in pausa il monitoraggio di questo job?',
            ],
            'messages' => [
                'success' => 'Monitoraggio messo in pausa con successo',
            ],
            'icon' => 'pause',
            'color' => 'warning',
        ],
        'resume' => [
            'label' => 'Riprendi',
            'modal' => [
                'heading' => 'Riprendi Job Status',
                'description' => 'Vuoi riprendere il monitoraggio di questo job?',
            ],
            'messages' => [
                'success' => 'Monitoraggio ripreso con successo',
            ],
            'icon' => 'redo',
            'color' => 'success',
        ],
        'stop' => [
            'label' => 'Ferma',
            'modal' => [
                'heading' => 'Ferma Job Status',
                'description' => 'Sei sicuro di voler fermare il monitoraggio di questo job?',
            ],
            'messages' => [
                'success' => 'Monitoraggio fermato con successo',
            ],
            'icon' => 'stop',
            'color' => 'danger',
        ],
        'export' => [
            'label' => 'Esporta',
            'modal' => [
                'heading' => 'Esporta Dati Job Status',
                'description' => 'Seleziona il formato per esportare i dati del job',
            ],
            'messages' => [
                'success' => 'Dati esportati con successo',
            ],
            'icon' => 'download',
            'color' => 'info',
        ],
        'label' => 'Stato Jobs',
        'sort' => '73',
        'icon' => 'job-status-animated',
    ],
    'messages' => [
        'no_jobs' => 'Nessun job monitorato al momento',
        'job_started' => 'Monitoraggio del job avviato',
        'job_paused' => 'Monitoraggio del job messo in pausa',
        'job_resumed' => 'Monitoraggio del job ripreso',
        'job_stopped' => 'Monitoraggio del job fermato',
        'job_exported' => 'Dati esportati correttamente',
    ],
    'title' => 'Warteschlangen-Befehle',
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'widget' => [
        'heading' => 'Job-Status',
        'queue_connection' => 'Queue-Verbindung',
        'dummy_action' => '1000 Testaktionen',
    ],
    'commands' => ['queue_clear' => 'Warteschlange leeren: löscht alle wartenden Jobs', 'queue_failed' => 'Fehlgeschlagene Jobs auflisten', 'queue_flush' => 'Alle fehlgeschlagenen Jobs löschen', 'queue_prune-batches' => 'Batches löschen, die älter als 24 Stunden sind', 'queue_prune-failed' => 'Fehlgeschlagene Jobs löschen, die älter als 24 Stunden sind', 'queue_restart' => 'Worker nach dem laufenden Job neu starten', 'queue_retry_all' => 'Alle fehlgeschlagenen Jobs erneut einreihen', 'route_list' => 'Routen der Anwendung auflisten',
    ],
    'confirm' => 'Dieser Befehl löscht Daten und kann nicht rückgängig gemacht werden. Fortfahren?',
    'output' => 'Ergebnis des letzten Befehls',
    'commands_heading' => 'Befehle der Warteschlange',
    'run' => 'Ausführen',
    'config' => [
        'connection' => 'Verbindung',
        'failed' => 'Fehlgeschlagene Jobs',
        'batches' => 'Batches',
        'retry_after' => 'Erneut nach',
        'retry_after_hint' => 'Ein hängender Job kommt nach dieser Zeit zurück in die Warteschlange',
        'driver_hints' => [
            'sync' => 'Synchron: Jobs laufen sofort, kein Worker',
            'database' => 'Datenbank-Warteschlange: braucht einen laufenden Worker',
            'redis' => 'Redis-Warteschlange: braucht einen laufenden Worker',
            'sqs' => 'Amazon-SQS-Warteschlange: braucht einen laufenden Worker',
        ],
    ],
    'commands_description' => 'Rote Befehle löschen Daten und fragen nach Bestätigung. Die Ausgabe erscheint unten.',
    'groups' => [
        'safe' => 'Wartung',
        'danger' => 'Bereinigung: löschen Daten',
    ],
];
