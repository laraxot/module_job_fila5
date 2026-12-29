<?php

declare(strict_types=1);

namespace Modules\Job\Actions\FailedJob;

use Modules\Job\Filament\Resources\FailedJobResource;
use Modules\Job\Models\FailedJob;
use Spatie\QueueableAction\QueueableAction;

/**
 * Scarta i job falliti indicati, solo fra quelli che chi agisce puo' vedere, e lo scrive nel registro attivita'.
 *
 * Prima «Elimina tutti» faceva `truncate()` sulla tabella: la eseguiva anche chi apriva il pannello con `job::admin`
 * e vedeva l'elenco vuoto (#1343).
 */
class DiscardFailedJobsAction
{
    use QueueableAction;

    public const string EVENT = 'job.failed.discarded';

    /**
     * @param  list<string>|null  $ids  chiavi di `failed_jobs`; null = tutti quelli visibili
     * @return int quanti job sono stati cancellati
     */
    public function execute(?array $ids = null): int
    {
        $query = FailedJobResource::getEloquentQuery();
        if ($ids !== null) {
            $query->whereKey($ids);
        }

        $keys = [];
        $types = [];
        foreach ($query->toBase()->select(['id', 'payload->displayName as job_type'])->cursor() as $row) {
            if (! $row instanceof \stdClass) {
                continue;
            }
            $keys[] = $row->id;
            $types[] = is_string($row->job_type) ? $row->job_type : '';
        }

        // Si cancellano le righe lette, non «tutto»: un job fallito nel frattempo resta da guardare.
        $deleted = 0;
        foreach (array_chunk($keys, 500) as $chunk) {
            $deleted += FailedJob::query()->whereKey($chunk)->toBase()->delete();
        }

        if ($deleted > 0) {
            app(LogQueueOperationAction::class)->execute(self::EVENT, $types);
        }

        return $deleted;
    }
}
