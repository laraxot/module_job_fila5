<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Modules\Job\Actions\FailedJob\DiscardFailedJobsAction;
use Modules\Job\Actions\FailedJob\RetryFailedJobsAction;
use Modules\Job\Filament\Resources\FailedJobResource\Pages\ListFailedJobs;
use Modules\Job\Models\FailedJob;
use Modules\Job\Models\Job;
use Modules\Job\Tests\TestCase;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\Role;
use Spatie\Activitylog\Models\Activity;

use function Safe\json_encode;

uses(TestCase::class);

/*
 * #1343: consultare i job falliti e agire (ritentare, scartare) dal pannello Job. Righe sintetiche, nessun job gira:
 * la coda e' `database`, quindi ritentare vuol dire solo rimettere la riga in `jobs`.
 */
beforeEach(function (): void {
    config([
        'queue.default' => 'database',
        'queue.connections.database.connection' => (new Job)->getConnectionName(),
        'queue.failed.database' => (new FailedJob)->getConnectionName(),
    ]);
    app()->forgetInstance('queue.failer');
    FailedJob::query()->delete();
    Job::query()->delete();
});

function makeBackofficeFailedJob(string $type, string $failedAt = '2026-12-20 10:00:00'): FailedJob
{
    $uuid = (string) Str::uuid();
    $model = new FailedJob;
    $id = DB::connection($model->getConnectionName())->table($model->getTable())->insertGetId([
        'uuid' => $uuid,
        'connection' => 'database',
        'queue' => 'default',
        'payload' => json_encode(['uuid' => $uuid, 'displayName' => $type, 'job' => 'x', 'attempts' => 4, 'data' => ['to' => 'persona@example.test']]),
        'exception' => 'RuntimeException: provider non raggiungibile',
        'failed_at' => $failedAt,
    ]);

    return FailedJob::query()->findOrFail($id);
}

function actAsJobPanelUser(string $role): void
{
    $user = UserFactory::new()->createOne(['is_active' => true]);
    $user->assignRole(Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']));
    test()->actingAs($user);
    Filament::setCurrentPanel(Filament::getPanel('job::admin'));
}

test('job::admin non vede i job di sistema e non puo ritentarli ne cancellarli', function (): void {
    Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
    makeBackofficeFailedJob('Modules\Notify\Notifications\RecordNotification');
    actAsJobPanelUser('job::admin');

    Livewire::test(ListFailedJobs::class)
        ->assertOk()
        ->assertCountTableRecords(0)
        ->assertTableActionHidden('retry_all')
        ->assertTableActionHidden('delete_all')
        ->assertTableBulkActionHidden('retry_selected')
        ->assertTableBulkActionHidden('delete_selected');

    // Anche chiamando le Action senza passare dai pulsanti.
    expect(app(DiscardFailedJobsAction::class)->execute())->toBe(0)
        ->and(app(RetryFailedJobsAction::class)->execute())->toBe(0)
        ->and(FailedJob::query()->count())->toBe(1);
});

test('i job selezionati tornano in coda, gli altri restano fra i falliti', function (): void {
    $invite = makeBackofficeFailedJob('Modules\Notify\Notifications\RecordNotification');
    $other = makeBackofficeFailedJob('Modules\Job\Notifications\TaskCompleted');
    actAsJobPanelUser('super-admin');

    Livewire::test(ListFailedJobs::class)
        ->assertCanSeeTableRecords([$invite, $other])
        ->assertTableActionDoesNotExist('edit')
        ->callTableBulkAction('retry_selected', [$invite])
        ->assertNotified();

    expect(FailedJob::query()->pluck('uuid')->all())->toBe([$other->uuid])
        ->and(Job::query()->count())->toBe(1);

    $activity = Activity::query()->where('event', RetryFailedJobsAction::EVENT)->latest('id')->firstOrFail();
    expect($activity->causer_id)->toEqual(auth()->id())
        ->and($activity->properties?->toArray())->toBe(['count' => 1, 'jobs' => ['RecordNotification' => 1]])
        ->and(json_encode($activity->toArray()))->not->toContain('persona@example.test');
});

test('i filtri per tipo e per data isolano un lancio di inviti', function (): void {
    $old = makeBackofficeFailedJob('Modules\Notify\Notifications\RecordNotification', '2026-12-01 09:00:00');
    $recent = makeBackofficeFailedJob('Modules\Notify\Notifications\RecordNotification', '2026-12-27 09:00:00');
    $other = makeBackofficeFailedJob('Modules\Job\Notifications\TaskCompleted', '2026-12-27 09:00:00');
    actAsJobPanelUser('super-admin');

    Livewire::test(ListFailedJobs::class)
        ->filterTable('job_type', ['Modules\Notify\Notifications\RecordNotification'])
        ->assertCanSeeTableRecords([$old, $recent])
        ->assertCanNotSeeTableRecords([$other])
        ->filterTable('failed_at', ['failed_from' => '2026-12-27', 'failed_until' => '2026-12-27'])
        ->assertCanSeeTableRecords([$recent])
        ->assertCanNotSeeTableRecords([$old, $other]);
});

test('ritentare ed eliminare una riga e tutte', function (): void {
    $first = makeBackofficeFailedJob('A');
    $second = makeBackofficeFailedJob('B');
    makeBackofficeFailedJob('C');
    makeBackofficeFailedJob('D');
    actAsJobPanelUser('super-admin');

    Livewire::test(ListFailedJobs::class)
        ->callTableAction('retry', $first)
        ->callTableAction('delete', $second);
    expect(FailedJob::query()->count())->toBe(2)->and(Job::query()->count())->toBe(1);

    Livewire::test(ListFailedJobs::class)->callTableAction('delete_all');
    expect(FailedJob::query()->count())->toBe(0)->and(Job::query()->count())->toBe(1)
        ->and(Activity::query()->where('event', DiscardFailedJobsAction::EVENT)->count())->toBe(2);
});

test('la tabella parla in parole: nome del lavoro e motivo, col tipo tecnico distinto nel filtro', function (): void {
    $failed = makeBackofficeFailedJob('Filament\Actions\Exports\Jobs\ExportCsv');
    makeBackofficeFailedJob('Filament\Actions\Exports\Jobs\PrepareCsvExport');
    DB::connection($failed->getConnectionName())->table($failed->getTable())->update(['exception' => 'PDOException: SQLSTATE[HY000] [2002] Connection refused']);
    actAsJobPanelUser('super-admin');

    $page = Livewire::test(ListFailedJobs::class)
        ->assertTableColumnStateSet('job', 'Esportazione su file', $failed)
        ->assertTableColumnStateSet('error', __('job::failed_jobs.hints.connection_refused'), $failed);

    $list = $page->instance();
    assert($list instanceof ListFailedJobs);
    $filter = $list->getTable()->getFilter('job_type');
    assert($filter instanceof SelectFilter);
    expect($filter->getOptions())->toBe([
        'Filament\Actions\Exports\Jobs\ExportCsv' => 'Esportazione su file (ExportCsv)',
        'Filament\Actions\Exports\Jobs\PrepareCsvExport' => 'Esportazione su file (PrepareCsvExport)',
    ]);
});
