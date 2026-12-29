<?php

declare(strict_types=1);
/**
 * @see https://gitlab.com/amvisor/filament-failed-jobs/-/blob/master/src/resources/JobBatchesResource/Pages/ListJobBatches.php?ref_type=heads
 */

namespace Modules\Job\Filament\Resources\JobBatchResource\Pages;

use Modules\Job\Filament\Resources\JobBatchResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

/**
 * La pulizia dei batch vecchi sta nella tabella (`JobBatchesTable`): qui era lo stesso pulsante una seconda volta.
 */
class ListJobBatches extends XotBaseListRecords
{
    protected static string $resource = JobBatchResource::class;
}
