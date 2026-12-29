<?php

declare(strict_types=1);

use Filament\Widgets\Widget;
use Illuminate\Support\Arr;
use Modules\Job\Filament\Pages\JobStatus;
use Modules\Job\Filament\Widgets\ClockWidget;
use Modules\Job\Filament\Widgets\QueueListenWidget;
use Modules\Job\Tests\TestCase;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;
use Webmozart\Assert\Assert;

use function Safe\class_uses;
use function Safe\file_get_contents;
use function Safe\preg_match;

uses(TestCase::class);

/*
 * quaeris-tv/base_quaeris_fila5#1332: il pulsante dei widget della coda lanciava `queue:listen`
 * dentro la richiesta Livewire, che restava aperta finche' il processo viveva.
 */
dataset('queue widgets', [
    'ClockWidget' => [ClockWidget::class, 'clock-widget'],
    'QueueListenWidget' => [QueueListenWidget::class, 'queue-listen'],
]);

test('il widget non avvia processi e non espone metodi Livewire che lo facciano', function (string $class, string $view): void {
    Assert::classExists($class);
    $source = file_get_contents((string) (new ReflectionClass($class))->getFileName());

    expect($source)->not->toContain('Process::')
        ->and($source)->not->toContain('sleep(')
        ->and(method_exists($class, 'begin'))->toBeFalse()
        ->and(method_exists($class, 'beginProcess'))->toBeFalse()
        ->and(method_exists($class, 'beginStream'))->toBeFalse();

    $blade = file_get_contents(dirname(__DIR__, 3).'/resources/views/filament/widgets/'.$view.'.blade.php');
    expect($blade)->not->toContain('wire:click')
        ->and($blade)->toContain('job::common.queue_workers.server_managed');
})->with('queue widgets');

test('il widget e\' riservato al super-admin anche quando un pannello lo scopre da solo', function (string $class): void {
    expect(class_uses($class))->toHaveKey(SuperAdminOnlyTrait::class)
        ->and((new ReflectionMethod($class, 'canView'))->getDeclaringClass()->getName())->toBe($class);
})->with('queue widgets');

test('il testo che spiega dove si gestiscono i worker esiste in ogni lingua del modulo', function (): void {
    foreach (['it', 'en', 'de', 'es'] as $locale) {
        $lang = require dirname(__DIR__, 3).'/lang/'.$locale.'/common.php';
        Assert::isArray($lang);
        expect(Arr::get($lang, 'queue_workers.heading'))->toBeString($locale)
            ->and(Arr::get($lang, 'queue_workers.server_managed'))->toBeString($locale);
    }
});

test('il widget usa la propria vista e non una omonima rimasta da una versione precedente', function (string $class, string $view): void {
    Assert::subclassOf($class, Widget::class);
    $property = (new ReflectionClass($class))->getProperty('view');

    // `clock.blade.php` chiedeva una variabile `$time` che il widget non passa: la pagina Stato del job dava 500 (#1315).
    expect($property->getValue(new $class))->toBe('job::filament.widgets.'.$view);
})->with('queue widgets');

test('nessuna pagina o widget del pannello avvia un worker della coda (#1332)', function (): void {
    // worker:check lancia `queue:work ... &` dal processo che lo chiama: dal browser
    // diventerebbe un worker del server web, lo stesso difetto del vecchio pulsante.
    $dir = dirname(__DIR__, 3).'/app/Filament';
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
    $offending = [];
    foreach ($files as $file) {
        Assert::isInstanceOf($file, SplFileInfo::class);
        if ($file->getExtension() !== 'php') {
            continue;
        }
        $source = file_get_contents($file->getPathname());
        if (preg_match("/['\"](?:worker:check|queue:work|queue:listen)\\b[^'\"]*['\"]\\s*(?:=>|[,)])/", $source) === 1) {
            $offending[] = $file->getFilename();
        }
    }
    expect($offending)->toBe([])
        ->and((new JobStatus)->getAllowedCommands())->not->toContain('worker:check');
});
