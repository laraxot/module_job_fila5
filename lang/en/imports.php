<?php

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'name' => [
            'label' => 'Name',
        ],
        'created_at' => [
            'label' => 'Created at',
        ],
    ],
    'actions' => [
        'edit' => [
            'label' => 'Modifica Job',
            'icon' => 'edit',
            'tooltip' => 'edit',
        ],
    ],
    'table' => [
        'empty_heading' => 'No imports',
        'empty_description' => 'There are no imports to show: clear the active filters.',
    ],
    'filters' => [
        'completed_at' => [
            'label' => 'Completed',
        ],
        'with_failures' => [
            'label' => 'With failed rows',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-arrow-down-tray',
    ],
];
