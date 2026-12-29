<?php

declare(strict_types=1);

namespace Modules\Job\Actions\FailedJob;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Spatie\QueueableAction\QueueableAction;

/**
 * Chi ha ritentato o scartato quali job, nel registro attivita' (#1343).
 *
 * Solo il numero e le classi dei job: il payload contiene i destinatari e non va copiato altrove.
 */
class LogQueueOperationAction
{
    use QueueableAction;

    /**
     * @param  list<string>  $jobTypes  una classe per job, ripetuta
     */
    public function execute(string $event, array $jobTypes): void
    {
        $types = [];
        foreach ($jobTypes as $type) {
            $name = $type === '' ? 'Job' : class_basename($type);
            $types[$name] = ($types[$name] ?? 0) + 1;
        }

        $user = Auth::user();

        // L'operazione e' gia' avvenuta: un registro non raggiungibile si segnala, non la fa sembrare fallita.
        try {
            activity('job')
                ->causedBy($user instanceof Model ? $user : null)
                ->event($event)
                ->withProperties(['count' => count($jobTypes), 'jobs' => $types])
                ->log($event);
        } catch (\Throwable $exception) {
            report($exception);
        }
    }
}
