<?php

declare(strict_types=1);

return [
    'sections' => [
        'status' => [
            'title' => 'Estado de los trabajos',
        ],
    ],
    'fields' => [
        'connection' => [
            'label' => 'Conexión de la cola', 'helper_text' => 'Al cambiarla se reescribe QUEUE_CONNECTION en el archivo .env del servidor.',
        ],
    ],
    'actions' => [
        'dummy' => [
            'label' => 'Poner en cola 1000 trabajos de prueba', 'confirm' => 'Se pondrán en cola 1000 trabajos de prueba que no hacen nada. ¿Continuar?',
        ],
    ],
    'counters' => ['jobs' => 'Trabajos en cola', 'failed_jobs' => 'Trabajos fallidos', 'batches' => 'Lotes de trabajos'],
];
