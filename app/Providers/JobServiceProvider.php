<?php

declare(strict_types=1);
/**
 * Class Modules\Job\Providers\JobServiceProvider.
 *
 * @see https://github.com/mooxphp/jobs/blob/main/src/JobManagerProvider.php
 */

namespace Modules\Job\Providers;

use Filament\Actions\Exports\Models\Export;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Event;
use Modules\Job\Actions\Schedule\RegisterDatabaseSchedulesAction;
use Modules\Job\Actions\Scheduler\RecordSchedulerHeartbeatAction;
use Modules\Xot\Providers\XotBaseServiceProvider;
use Override;

class JobServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'Job';

    protected string $module_dir = __DIR__;

    protected string $module_ns = __NAMESPACE__;

    #[Override]
    public function boot(): void
    {
        parent::boot();
        Import::polymorphicUserRelationship();
        Export::polymorphicUserRelationship();

        // Battito dello scheduler ogni minuto: la pagina Pianificazione (e chi ci rimanda) sa se schedule:run gira davvero.
        $this->callAfterResolving(Schedule::class, static function (Schedule $schedule): void {
            $schedule->call(static fn () => app(RecordSchedulerHeartbeatAction::class)->execute())
                ->everyMinute()
                ->name('job:scheduler-heartbeat');
        });

        // Le pianificazioni salvate a database (#1365). Si leggono solo quando parte lo scheduler, non a ogni comando artisan:
        // `migrate` su un database vuoto non deve cercare la tabella `schedules`.
        Event::listen(CommandStarting::class, static function (CommandStarting $event): void {
            if (in_array($event->command, RegisterDatabaseSchedulesAction::SCHEDULER_COMMANDS, true)) {
                app(RegisterDatabaseSchedulesAction::class)->execute(app(Schedule::class));
            }
        });
    }

    /**
     * Hook metriche queue (disabilitato): tenuto per contratto di coverage/reflection.
     *
     * @see Modules/Job/docs/wiki/topics/dry-kiss.md
     */
    public function registerQueue(): void
    {
    }
}
