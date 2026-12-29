<?php

declare(strict_types=1);

use Modules\Job\Filament\Pages\JobMonitor;
use Modules\Job\Filament\Pages\JobStatus;
use Modules\Job\Filament\Widgets\FailedJobsWidget;
use Modules\Job\Filament\Widgets\JobMonitorOverviewWidget;
use Modules\Job\Filament\Widgets\LatestJobRunsWidget;
use Modules\Job\Tests\TestCase;

/*
 * Pagine del pannello Job riviste (issue laraxot/laravelpizza.com#625): Job Monitor fatto di widget, Job Status con
 * comandi descritti.
 * Doc: Modules/Job/docs/admin-panel-pages.md
 */
uses(TestCase::class);

it('builds the job monitor from widgets, without artisan commands', function (): void {
    $page = new JobMonitor;
    $header = (new ReflectionMethod($page, 'getHeaderWidgets'))->invoke($page);
    $footer = (new ReflectionMethod($page, 'getFooterWidgets'))->invoke($page);

    expect($header)->toBe([JobMonitorOverviewWidget::class])
        ->and($footer)->toBe([FailedJobsWidget::class, LatestJobRunsWidget::class]);
});

it('describes every job status command in the language file and asks confirmation only for destructive ones', function (): void {
    $acts = (new JobStatus)->getActs();

    foreach ($acts as $act) {
        expect($act->label)->not->toContain('job::')->not->toBe($act->name);
    }

    $dangerous = array_values(array_map(
        static fn (object $act): string => $act->name,
        array_filter($acts, static fn (object $act): bool => $act->danger),
    ));
    expect($dangerous)->toEqualCanonicalizing(['queue:prune-batches', 'queue:prune-failed', 'queue:flush', 'queue:clear']);
});
