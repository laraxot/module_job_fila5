<?php

declare(strict_types=1);

namespace Modules\Job\Actions\FailedJob;

use Illuminate\Support\Facades\Artisan;
use Modules\Job\Filament\Resources\FailedJobResource;
use Spatie\QueueableAction\QueueableAction;

/**
 * Rimette in coda i job falliti indicati, solo fra quelli che chi agisce puo' vedere, e lo scrive nel registro attivita'.
 *
 * Passa da `queue:retry` di Laravel (azzera i tentativi e toglie la riga da `failed_jobs`), non lo riscrive.
 */
class RetryFailedJobsAction
{
    use QueueableAction;

    public const string EVENT = 'job.failed.retried';

    /**
     * @param  list<string>|null  $ids  chiavi di `failed_jobs`; null = tutti quelli visibili
     * @return int quanti job sono tornati in coda
     */
    public function execute(?array $ids = null): int
    {
        // `queue:retry` cerca per uuid: una riga senza uuid non si puo' ritentare.
        $query = FailedJobResource::getEloquentQuery()->whereNotNull('uuid')->where('uuid', '!=', '');
        if ($ids !== null) {
            $query->whereKey($ids);
        }

        $uuids = [];
        $types = [];
        foreach ($query->toBase()->select(['uuid', 'payload->displayName as job_type'])->cursor() as $row) {
            if (! $row instanceof \stdClass || ! is_string($row->uuid)) {
                continue;
            }
            $uuids[] = $row->uuid;
            $types[] = is_string($row->job_type) ? $row->job_type : '';
        }

        if ($uuids === []) {
            return 0;
        }

        Artisan::call('queue:retry', ['id' => $uuids]);
        app(LogQueueOperationAction::class)->execute(self::EVENT, $types);

        return count($uuids);
    }
}
