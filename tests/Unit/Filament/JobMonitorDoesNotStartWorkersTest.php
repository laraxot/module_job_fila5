<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Modules\Job\Filament\Pages\JobStatus;
use Modules\Job\Filament\Widgets\ClockWidget;
use Modules\Job\Filament\Widgets\JobStatusWidget;
use Modules\Job\Tests\TestCase;

use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * quaeris-tv/base_quaeris_fila5#1332: aprire «Monitoraggio della coda» eseguiva `worker:check`, che avvia un worker sul
 * server. Una GET non avvia processi, e nessun pulsante del pannello avvia un worker.
 */
it('opens the queue monitor without running worker:check', function (): void {
    $kernel = Mockery::mock(Kernel::class);
    $kernel->shouldReceive('call')->once()->withArgs(static fn (string $command): bool => $command === 'queue:monitor')->andReturn(0);
    $kernel->shouldReceive('output')->andReturn("\n  Queue name\n");
    app()->instance(Kernel::class, $kernel);

    $widget = new JobStatusWidget;
    $widget->mount();

    expect($widget->out)->toBe('  Queue name')->not->toContain('<br/>');
});

it('asks for confirmation only before the commands that delete data', function (): void {
    $confirm = [];
    foreach ((new JobStatus)->getActs() as $act) {
        $confirm[$act->name] = $act->confirm;
    }

    expect($confirm)->not->toHaveKey('worker:check')
        ->and($confirm['queue:clear'])->toBeString()->not->toStartWith('job::')
        ->and($confirm['queue:failed'])->toBeNull();

    foreach ((new JobStatusWidget)->getActs() as $act) {
        expect($act->label)->not->toStartWith('job::')->not->toStartWith('queue:')
            ->and($act->confirm !== null)->toBe($act->danger);
    }
});

it('translates the page commands in every language of the file', function (): void {
    foreach (['it', 'en', 'de'] as $locale) {
        app()->setLocale($locale);
        foreach ((new JobStatus)->getActs() as $act) {
            expect($act->label)->not->toStartWith('job::');
        }
    }
});

// La vista risolta dal nome della classe era una vecchia copia con `$time`: la pagina «Stato job» andava in errore 500.
it('renders the clock widget with the read-only view', function (): void {
    expect((new ReflectionProperty(ClockWidget::class, 'view'))->getValue(new ClockWidget))->toBe('job::filament.widgets.clock-widget');

    $source = file_get_contents(dirname(__DIR__, 3).'/resources/views/filament/widgets/clock-widget.blade.php');
    expect($source)->not->toContain('$time')->toContain('job::common.queue_workers.server_managed');
});
