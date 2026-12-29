<?php

declare(strict_types=1);
// Job translations — LangServiceProvider SSoT (never ->label() in Filament PHP).
// claude-audit static: pages/widgets/navigation slice (fields → job_fields.php).
// Canon: Modules/Job/docs/wiki — domain i18n only.

return [
    'pages' => [
        'index' => [
            'title' => 'Elenco job',
            'subtitle' => 'Gestione dei processi in background',
            'description' => 'Visualizza e gestisci tutti i job del sistema',
        ],
        'create' => [
            'title' => 'Nuovo job',
            'subtitle' => 'Crea un nuovo job',
            'description' => 'Inserisci i dettagli per creare un nuovo job',
        ],
        'edit' => [
            'title' => 'Modifica job',
            'subtitle' => 'Modifica i dettagli del job',
            'description' => 'Aggiorna le informazioni del job selezionato',
        ],
        'view' => [
            'title' => 'Dettagli job',
            'subtitle' => 'Visualizza i dettagli completi del job',
            'description' => 'Informazioni dettagliate sul job selezionato',
        ],
    ],
    'widgets' => [
        'job_overview' => [
            'title' => 'Panoramica Job',
            'description' => 'Statistiche sui job del sistema',
        ],
        'recent_jobs' => [
            'title' => 'Job Recenti',
            'description' => 'Ultimi job eseguiti',
        ],
        'failed_jobs' => [
            'title' => 'Job falliti',
            'description' => 'Job che hanno avuto errori',
        ],
    ],
    'navigation' => [
        'name' => 'Job',
        'plural' => 'Job',
        'group' => [
            'name' => 'Job',
            'description' => 'Gestione dei processi in background',
        ],
        'label' => 'Job',
        'sort' => 30,
        'icon' => 'heroicon-o-cpu-chip',
        'tooltip' => 'Gestisci i processi in background',
        'helper_text' => '',
    ],
];
