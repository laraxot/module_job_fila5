<?php

declare(strict_types=1);

namespace Modules\Job\Tests\Feature\Scheduler;

use Illuminate\Console\Events\CommandStarting;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule as LaravelSchedule;
use Modules\Job\Actions\Command\GetCommandsAction;
use Modules\Job\Actions\Schedule\GetActiveSchedulesAction;
use Modules\Job\Actions\Schedule\RegisterDatabaseSchedulesAction;
use Modules\Job\Filament\Resources\ScheduleResource\Tables\SchedulesTable;
use Modules\Job\Models\Schedule;
use Modules\Job\Models\ScheduleHistory;
use Modules\Job\Tests\TestCase;
use PHPUnit\Framework\Assert;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;

/*
 * Le pianificazioni attive salvate a database girano davvero con `schedule:run` (#1365), solo se il comando e' ammesso.
 */
uses(TestCase::class);

beforeEach(function (): void {
    Schedule::query()->delete();
    config(['job.config.database_schedules.allowed_commands' => ['inspire', 'auth:clear-resets', 'health:check', 'queue:prune-batches']]);
});

/**
 * @param  array<string, mixed>  $attributes
 */
function savedSchedule(array $attributes = []): Schedule
{
    $schedule = new Schedule;
    $schedule->forceFill(['command' => 'inspire', 'expression' => '* * * * *', 'status' => '1', ...$attributes])->save();

    return $schedule->refresh();
}

/** @return list<Event> */
function registeredEvents(): array
{
    $schedule = new LaravelSchedule;
    app(RegisterDatabaseSchedulesAction::class)->execute($schedule);

    return array_values($schedule->events());
}

it('hands the active rows to the Laravel scheduler when schedule:run starts, and to no other command', function (): void {
    $row = savedSchedule(['expression' => '7 3 * * *']);
    $scheduler = app(LaravelSchedule::class);
    $mine = static fn (): int => collect($scheduler->events())
        ->filter(static fn (Event $event): bool => $event->mutexName() === 'job-schedule-'.$row->id)->count();

    event(new CommandStarting('migrate', new ArrayInput([]), new NullOutput));
    expect($mine())->toBe(0);

    event(new CommandStarting('schedule:run', new ArrayInput([]), new NullOutput));
    expect($mine())->toBe(1);
});

it('ignores disabled and trashed rows, also where status is a MySQL tinyint', function (): void {
    $active = savedSchedule();
    savedSchedule(['status' => '0']);
    savedSchedule(['deleted_at' => now()]);

    expect(app(GetActiveSchedulesAction::class)->execute()->pluck('id')->all())->toBe([$active->id]);
});

it('never runs a command outside the allowed list', function (string $command): void {
    savedSchedule(['command' => $command, 'command_custom' => 'inspire']);

    expect(registeredEvents())->toBe([]);
})->with(['migrate:fresh', 'xot:execute-sql', 'user:super-admin', 'custom', 'inspire; id', 'inspire --help']);

it('runs nothing when the allowed list is empty', function (): void {
    savedSchedule();
    config(['job.config.database_schedules.allowed_commands' => []]);

    expect(registeredEvents())->toBe([]);
});

it('passes timing, environments and switches to Laravel', function (): void {
    savedSchedule([
        'expression' => '15 4 * * 1', 'environments' => ['production'], 'without_overlapping' => 1,
        'on_one_server' => 1, 'run_in_background' => 1, 'even_in_maintenance_mode' => 1,
    ]);
    $event = registeredEvents()[0];

    expect($event->expression)->toBe('15 4 * * 1')
        ->and($event->environments)->toBe(['production'])
        ->and($event->withoutOverlapping)->toBeTrue()
        ->and($event->onOneServer)->toBeTrue()
        ->and($event->runInBackground)->toBeTrue()
        ->and($event->evenInMaintenanceMode)->toBeTrue();
});

it('builds the command line from the form values and escapes every one of them', function (): void {
    savedSchedule(['command' => 'auth:clear-resets', 'params' => [['name' => 'name', 'value' => '--x; touch pwned']]]);
    savedSchedule(['command' => 'health:check', 'options_with_value' => [
        ['name' => 'no-notification', 'value' => '1'],
        ['name' => 'do-not-store-results', 'value' => '0'],
        ['name' => 'fail-command-on-failing-check', 'value' => null],
    ]]);
    savedSchedule(['command' => 'queue:prune-batches', 'options_with_value' => [['name' => 'hours', 'value' => '48; id']]]);
    [$argument, $flags, $value] = registeredEvents();

    expect($argument->command)->toEndWith("auth:clear-resets '--' '--x; touch pwned'")
        ->and($flags->command)->toEndWith("health:check '--no-notification'")
        ->and($value->command)->toEndWith("queue:prune-batches '--hours=48; id'");
});

it('skips only the broken row', function (array $broken): void {
    /** @var array<string, mixed> $broken */
    savedSchedule($broken);
    $good = savedSchedule();

    expect(array_map(static fn (Event $event): string => $event->mutexName(), registeredEvents()))->toBe(['job-schedule-'.$good->id]);
})->with([
    'cron' => [['expression' => 'every day']],
    'unknown option' => [['options_with_value' => [['name' => 'nope', 'value' => '1']]]],
    // Opzione globale di Artisan: sposterebbe l'esecuzione su un altro ambiente, non e' del comando.
    'global env option' => [['command' => 'health:check', 'options_with_value' => [['name' => 'env', 'value' => 'production']]]],
    'global env option, legacy field' => [['command' => 'health:check', 'options' => ['env' => 'production']]],
    'global help option' => [['options_with_value' => [['name' => 'help', 'value' => '1']]]],
]);

it('really runs the command and records it in the history', function (): void {
    $row = savedSchedule(['log_success' => 1]);
    registeredEvents()[0]->run(app());

    $history = ScheduleHistory::query()->where('schedule_id', $row->id)->get();
    expect($history)->toHaveCount(1)
        ->and($history->first()?->getRawOriginal('command'))->toBe('inspire')
        ->and(trim((string) $history->first()?->output))->not->toBe('');
});

it('records a failure only when asked to', function (): void {
    $logged = savedSchedule(['log_error' => 1]);
    $silent = savedSchedule(['log_error' => 0]);
    foreach (registeredEvents() as $event) {
        $event->command = '(echo boom; exit 3)';
        $event->run(app());
    }

    expect(ScheduleHistory::query()->where('schedule_id', $logged->id)->value('output'))->toContain('[exit 3]')->toContain('boom')
        ->and(ScheduleHistory::query()->where('schedule_id', $silent->id)->exists())->toBeFalse();
});

it('does not offer the global Artisan options in the schedule form data', function (): void {
    $inspire = app(GetCommandsAction::class)->execute()->toCollection()->firstWhere('name', 'inspire');
    $withValue = $inspire?->options['withValue'] ?? [];
    Assert::assertIsArray($withValue);
    $optionNames = array_column($withValue, 'name');

    expect($optionNames)->not->toContain('env')
        ->and($optionNames)->not->toContain('help')
        ->and($optionNames)->not->toContain('verbose');
});

it('says in the list that a command is not allowed instead of promising a next run', function (): void {
    expect(SchedulesTable::whenItRuns(savedSchedule(['command' => 'migrate:fresh'])))->toBe(__('job::schedules.fields.expression.not_allowed'))
        ->and(SchedulesTable::whenItRuns(savedSchedule(['expression' => '0 3 * * *'])))->toContain('03:00');
});
