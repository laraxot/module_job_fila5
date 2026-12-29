<?php

declare(strict_types=1);

// SettingPage des Moduls (BaseSettingPage, Xot). Alle Schlüssel, die AutoLabelAction liest, stehen
// hier: Ohne sie erzeugt das erste Rendern sie mit rohen Werten.
return [
    'navigation' => [
        'label' => 'Einstellungen',
        'group' => 'Konfiguration',
        'icon' => 'heroicon-o-cog-6-tooth',
        'sort' => 99,
    ],
    'title' => 'Einstellungen',
    'fields' => [
        'max_attempts' => [
            'label' => 'Versuche pro Job',
            'placeholder' => '3',
            'helper_text' => 'Wird an queue:work --tries übergeben, wenn worker:check den Worker startet. Nach dem letzten Versuch landet der Job bei den fehlgeschlagenen.',
            'tooltip' => '',
            'description' => '',
        ],
        'timeout_seconds' => [
            'label' => 'Maximale Dauer eines Jobs (Sekunden)',
            'placeholder' => '60',
            'helper_text' => 'Wird an queue:work --timeout übergeben. Muss unter dem retry_after der Queue-Verbindung bleiben, sonst startet derselbe Job zweimal.',
            'tooltip' => '',
            'description' => '',
        ],
        'sleep_seconds' => [
            'label' => 'Wartezeit bei leerer Queue (Sekunden)',
            'placeholder' => '5',
            'helper_text' => 'Wird an queue:work --sleep übergeben. Gilt nur für einen von worker:check gestarteten Worker: Ein bereits laufender ändert sich nicht, bis er neu gestartet wird.',
            'tooltip' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'save' => [
            'label' => 'Speichern',
            'icon' => 'heroicon-o-check',
            'tooltip' => 'Speichern',
        ],
        'profile' => [
            'label' => 'Profil',
            'icon' => 'heroicon-o-user-circle',
            'tooltip' => 'Profil',
        ],
        'logout' => [
            'label' => 'Abmelden',
            'icon' => 'heroicon-o-arrow-left-on-rectangle',
            'tooltip' => 'Abmelden',
        ],
    ],
];
