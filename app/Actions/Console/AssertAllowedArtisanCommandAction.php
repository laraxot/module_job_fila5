<?php

declare(strict_types=1);

namespace Modules\Job\Actions\Console;

use InvalidArgumentException;
use Spatie\QueueableAction\QueueableAction;

/**
<<<<<<< .merge_file_MO7jEk
<<<<<<< .merge_file_Xlf4sR
=======
 * Rifiuta ogni comando Artisan che non sia identico a una voce dell'allowlist.
 *
>>>>>>> .merge_file_NuiKpM
=======
 * Rifiuta ogni comando Artisan che non sia identico a una voce dell'allowlist.
 *
>>>>>>> .merge_file_3TQnNK
 * @see docs/contracts/assert-allowed-artisan-command-action.md
 *
 * @contract docs/contracts/assert-allowed-artisan-command-action.md
 */
final class AssertAllowedArtisanCommandAction
{
    use QueueableAction;

    /**
     * @param  list<string>  $allowed
     */
    public function execute(string $command, array $allowed): void
    {
        if (! in_array($command, $allowed, true)) {
            throw new InvalidArgumentException(sprintf('Artisan command [%s] is not allowed.', $command));
        }
    }
}
