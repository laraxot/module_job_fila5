<?php

declare(strict_types=1);

namespace Modules\Job\Actions;

use Spatie\QueueableAction\QueueableAction;

/**
 * Action di prova per verificare che una Action parta in coda.
 */
class DummyAction
{
    use QueueableAction;

    /** Azione di prova: un tentativo basta a vedere se il worker la esegue. */
    public int $tries = 1;

    public int $timeout = 60;

    /**
     * Undocumented function.
     */
    public function execute(): void
    {
        // The business logic goes here, this can be executed in an async job.
        echo 'hello'.PHP_EOL;
    }
}
