<?php

declare(strict_types=1);

namespace Modules\Job\Actions\Schedule;

use Illuminate\Support\Collection;
use Modules\Job\Filament\Resources\ScheduleResource\Tables\SchedulesTable;
use Modules\Job\Models\Schedule;
use Spatie\QueueableAction\QueueableAction;

/**
 * Restituisce gli schedule attivi (#1365).
 *
 * Lo stato si decide in PHP: su MySQL `status` e' un tinyint e
 * `status IN ('active', '1')` prende anche le righe a 0, perche' 'active'
 * confrontato con un numero vale 0. Nessuna cache: `job.config` non definisce
 * chiavi cache (il vecchio ramo `job::cache.*` era morto o Assert-fail).
 */
class GetActiveSchedulesAction
{
    use QueueableAction;

    /**
     * @return Collection<int, Schedule>
     */
    public function execute(): Collection
    {
        return $this->getModel()->newQuery()->get()
            ->filter(static fn (Schedule $schedule): bool => SchedulesTable::state($schedule) === 'active')
            ->values();
    }

    private function getModel(): Schedule
    {
        return app(Schedule::class);
    }
}
