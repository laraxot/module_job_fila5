<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Job Status',
        'plural' => 'Job Statuses',
        'group' => [
            'name' => 'Queue',
            'description' => 'Monitor job status',
        ],
        'label' => 'Queue commands',
        'sort' => 70,
        'icon' => 'job-status-animated',
    ],
    'fields' => [
        'name' => [
            'label' => 'Name',
            'tooltip' => 'Name of the monitored job',
            'placeholder' => 'Enter job name',
            'helper_text' => '',
            'description' => '',
        ],
        'guard_name' => [
            'label' => 'Guard',
            'tooltip' => 'Guard associated with the job',
            'placeholder' => 'Select guard',
            'helper_text' => '',
            'description' => '',
        ],
        'permissions' => [
            'label' => 'Permessi',
            'tooltip' => 'Permissions associated with the job',
            'placeholder' => 'Select permissions',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Updated at',
            'tooltip' => 'Date of the last job status update',
            'placeholder' => 'Update date',
            'helper_text' => '',
            'description' => '',
        ],
        'first_name' => [
            'label' => 'Name',
            'tooltip' => 'Name of the user who created or manages the job',
            'placeholder' => 'Manager name',
            'helper_text' => '',
            'description' => '',
        ],
        'last_name' => [
            'label' => 'Last name',
            'tooltip' => 'Last name of the user who created or manages the job',
            'placeholder' => 'Manager last name',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'start' => [
            'label' => 'Start',
            'modal' => [
                'heading' => 'Start Job Status',
                'description' => 'Do you want to start monitoring this job?',
            ],
            'messages' => [
                'success' => 'Monitoring started successfully',
            ],
            'icon' => 'play',
            'color' => 'primary',
        ],
        'pause' => [
            'label' => 'Pause',
            'modal' => [
                'heading' => 'Pause Job Status',
                'description' => 'Do you want to pause monitoring of this job?',
            ],
            'messages' => [
                'success' => 'Monitoring paused successfully',
            ],
            'icon' => 'pause',
            'color' => 'warning',
        ],
        'resume' => [
            'label' => 'Resume',
            'modal' => [
                'heading' => 'Resume Job Status',
                'description' => 'Do you want to resume monitoring of this job?',
            ],
            'messages' => [
                'success' => 'Monitoring resumed successfully',
            ],
            'icon' => 'redo',
            'color' => 'success',
        ],
        'stop' => [
            'label' => 'Stop',
            'modal' => [
                'heading' => 'Stop Job Status',
                'description' => 'Are you sure you want to stop monitoring this job?',
            ],
            'messages' => [
                'success' => 'Monitoring stopped successfully',
            ],
            'icon' => 'stop',
            'color' => 'danger',
        ],
        'export' => [
            'label' => 'Export',
            'modal' => [
                'heading' => 'Export Job Status Data',
                'description' => 'Select the format to export the job data',
            ],
            'messages' => [
                'success' => 'Data exported successfully',
            ],
            'icon' => 'download',
            'color' => 'info',
        ],
        'label' => 'Job Status',
        'sort' => '73',
        'icon' => 'job-status-animated',
    ],
    'messages' => [
        'no_jobs' => 'No jobs currently monitored',
        'job_started' => 'Job monitoring started',
        'job_paused' => 'Job monitoring paused',
        'job_resumed' => 'Job monitoring resumed',
        'job_stopped' => 'Job monitoring stopped',
        'job_exported' => 'Data exported successfully',
    ],
    'title' => 'Queue commands',
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'widget' => [
        'heading' => 'Job status',
        'queue_connection' => 'Queue connection',
        'dummy_action' => '1000 Dummy Action',
    ],
    'commands' => ['queue_clear' => 'Clear the queue: deletes every waiting job', 'queue_failed' => 'List failed jobs', 'queue_flush' => 'Delete all failed jobs', 'queue_prune-batches' => 'Delete batches older than 24 hours', 'queue_prune-failed' => 'Delete failed jobs older than 24 hours', 'queue_restart' => 'Restart the workers after the current job', 'queue_retry_all' => 'Put all failed jobs back in the queue', 'route_list' => 'List the application routes',
    ],
    'confirm' => 'This command deletes data and cannot be undone. Continue?',
    'output' => 'Result of the last command',
    'commands_heading' => 'Queue commands',
    'run' => 'Run',
    'config' => [
        'connection' => 'Connection',
        'failed' => 'Failed jobs',
        'batches' => 'Batches',
        'retry_after' => 'Retry after',
        'retry_after_hint' => 'A stuck job goes back on the queue after this time',
        'driver_hints' => [
            'sync' => 'Synchronous: jobs run immediately, no worker',
            'database' => 'Database queue: needs a running worker',
            'redis' => 'Redis queue: needs a running worker',
            'sqs' => 'Amazon SQS queue: needs a running worker',
        ],
    ],
    'commands_description' => 'Red commands delete data and ask for confirmation. The output appears below.',
    'groups' => [
        'safe' => 'Maintenance',
        'danger' => 'Clean-up: these delete data',
    ],
];
