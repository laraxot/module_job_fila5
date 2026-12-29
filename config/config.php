<?php

declare(strict_types=1);

use Illuminate\Support\Env;

$scheduleCommands = Env::get('JOB_DATABASE_SCHEDULE_COMMANDS', 'inspire,auth:clear-resets,cache:prune-stale-tags,backup:monitor,health:check');

return [
    'name' => 'Job',
    'icon' => 'heroicon-o-briefcase', // registro PanelModuleAdapter (#1315)
    'navigation_sort' => 40,
    'database_schedules' => [
        // Elenco chiuso dei comandi che le Attivita' pianificate del pannello possono eseguire (#1365). Il pannello si apre
        // anche a `job::admin`: aggiungere solo comandi innocui con qualunque argomento. Vuoto = non gira nessuna riga.
        'allowed_commands' => is_string($scheduleCommands) ? array_values(array_filter(array_map('trim', explode(',', $scheduleCommands)))) : [],
    ],
];
