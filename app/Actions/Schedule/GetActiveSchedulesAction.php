<?php

declare(strict_types=1);

namespace Modules\Job\Actions\Schedule;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Modules\Job\Filament\Resources\ScheduleResource\Tables\SchedulesTable;
use Modules\Job\Models\Schedule;
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

/**
 * Restituisce gli schedule attivi, con cache opzionale.
 */
class GetActiveSchedulesAction
{
    use QueueableAction;

    /**
     * @return Collection<int, Schedule>
     */
    public function execute(): Collection
    {
        if (config('job::cache.enabled')) {
            return $this->getFromCache();
        }

        return $this->loadActive();
    }

    /**
     * Lo stato si decide in PHP: su MySQL `status` e' un tinyint e `status IN ('active', '1')` prende anche le righe a 0,
     * perche' 'active' confrontato con un numero vale 0 (#1365).
     *
     * @return Collection<int, Schedule>
     */
    private function loadActive(): Collection
    {
        return $this->getModel()->newQuery()->get()
            ->filter(static fn (Schedule $schedule): bool => SchedulesTable::state($schedule) === 'active')
            ->values();
    }

    private function getModel(): Schedule
    {
        return app(Schedule::class);
    }

    /**
     * @return Collection<int, Schedule>
     */
    private function getFromCache(): Collection
    {
        Assert::string($store = config('job::cache.store'), '['.__LINE__.']['.class_basename($this).']');
        Assert::string($key = config('job::cache.key'), '['.__LINE__.']['.class_basename($this).']');

        $result = Cache::store($store)->rememberForever($key, fn (): Collection => $this->loadActive());
        Assert::isInstanceOf($result, Collection::class);

        /** @var Collection<int, Schedule> $result */
        return $result;
    }
}
