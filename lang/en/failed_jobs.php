<?php

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'connection' => [
            'label' => 'Connection',
        ],
        'queue' => [
            'label' => 'Queue',
        ],
        'failed_at' => [
            'label' => 'Failed at',
        ],
        'job' => ['label' => 'What did not go through'],
        'error' => ['label' => 'Reason and what to do'],
        'exception_class' => ['label' => 'Type'],
    ],
    'actions' => [
        'retry' => [
            'label' => 'Retry',
            'tooltip' => 'Put this job back on the queue',
            'confirm' => 'The job goes back on the queue and runs again. It only makes sense if the cause has been fixed.',
            'done' => 'Job back on the queue',
        ],
        'retry_all' => [
            'label' => 'Retry all',
            'confirm' => 'All failed jobs go back on the queue. It only makes sense if the causes have been fixed.',
            'done' => 'All failed jobs are back on the queue',
        ],
        'delete_all' => [
            'label' => 'Delete all',
            'confirm' => 'All failed work is lost, including rows hidden by the filters: messages not sent yet will no longer go out from here.',
            'done' => 'Failed jobs deleted',
        ],
        'retry_selected' => [
            'label' => 'Retry selected',
            'confirm' => 'The selected jobs go back on the queue. It only makes sense if the cause has been fixed.',
            'done' => 'Selected jobs back on the queue',
        ],
        'delete_selected' => [
            'label' => 'Delete selected',
            'confirm' => 'What you delete is lost: a message not sent yet will no longer go out from here.',
            'done' => 'Selected jobs deleted',
        ],
        'count' => 'Jobs affected: :count',
        'nothing_done' => 'No job to process: they may already have been retried or deleted',
        'view' => ['label' => 'Details'],
        'edit' => ['label' => 'Edit'],
        'delete' => ['label' => 'Delete'],
    ],
    'hints' => [
        'data_truncated' => 'The value does not fit the column: wrong column type or length. Fix the schema, then retry.',
        'duplicate_entry' => 'A record with the same unique key already exists: the job ran twice or the data is duplicated.',
        'unknown_column' => 'The column does not exist: a migration is missing or the code uses an old name.',
        'missing_table' => 'The table does not exist: a migration is missing or the connection points to the wrong database.',
        'connection_refused' => 'The database or service was unreachable when the job ran: if it answers now, retry.',
        'model_not_found' => 'The record the job worked on no longer exists: retrying will not help, delete the job.',
        'mail_server_refused' => 'The mail server refused the message or does not answer: check the mail settings, then retry.',
        'timeout' => 'The job ran out of time or attempts: make it lighter or raise the worker timeout.',
    ],
    'table' => [
        'empty_heading' => 'No failed jobs',
        'empty_description' => 'There are no failed jobs to show: clear the active filters.',
    ],
    'filters' => [
        'queue' => [
            'label' => 'Queue',
        ],
        'connection' => [
            'label' => 'Connection',
        ],
        'job_type' => [
            'label' => 'Job type',
        ],
        'failed_at' => [
            'label' => 'Failure date',
            'from' => 'Failed from',
            'until' => 'Failed until',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-exclamation-triangle',
    ],
];
