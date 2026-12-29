<?php

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'name' => [
            'label' => 'Name',
        ],
        'total_jobs' => [
            'label' => 'Total jobs',
        ],
        'pending_jobs' => [
            'label' => 'Pending jobs',
        ],
        'failed_jobs' => [
            'label' => 'Failed jobs',
        ],
        'created_at' => [
            'label' => 'Created at',
        ],
    ],
    'table' => [
        'empty_heading' => 'No job batches',
        'empty_description' => 'There are no batches to show: clear the active filters.',
    ],
    'filters' => [
        'with_failures' => [
            'label' => 'With failures',
        ],
    ],
];
