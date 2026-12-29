<?php

declare(strict_types=1);

use Filament\Notifications\DatabaseNotification;
use Modules\Job\Actions\DescribeFailedJobAction;
use Modules\Job\Actions\DescribeJobTypeAction;
use Modules\Job\Models\FailedJob;
use Modules\Job\Tests\TestCase;

use function Safe\json_encode;

uses(TestCase::class);

/* #1343: chi legge «Jobs Falliti» trova nomi e motivi in parole, forniti dal modulo che possiede la classe. */
beforeEach(function (): void {
    // Un modulo qualsiasi: Job non ne conosce nessuno.
    app('translator')->addLines([
        'job_types.Modules\Blog\Actions\PublishAction' => 'Pubblicazione',
        'job_errors.Modules\Blog\Exceptions\QuotaException' => 'Spazio finito: liberane, poi riprova.',
    ], app()->getLocale(), 'blog');
});

test('nome e motivo vengono dal modulo della classe', function (): void {
    $job = new FailedJob;
    $job->setRawAttributes([
        'id' => 1,
        'payload' => json_encode(['displayName' => 'Modules\Blog\Actions\PublishAction']),
        'exception' => "Modules\\Blog\\Exceptions\\QuotaException: quota 100% in /srv/laravel/x.php:3\n",
    ]);

    $info = app(DescribeFailedJobAction::class)->execute($job);

    expect($info['label'])->toBe('Pubblicazione')
        ->and($info['job'])->toBe('PublishAction')
        ->and($info['reason'])->toBe('Spazio finito: liberane, poi riprova.')
        ->and($info['message'])->toBe('quota 100%');
});

test('le classi del framework hanno un nome, quelle senza voce restano riconoscibili', function (): void {
    $types = app(DescribeJobTypeAction::class);

    expect($types->label(DatabaseNotification::class))->toBe('Avviso nel pannello')
        ->and($types->label('Modules\Blog\Actions\Unknown'))->toBe('Unknown')
        ->and($types->label('Modules\Missing\Actions\Unknown'))->toBe('Unknown')
        ->and($types->reason('RuntimeException'))->toBeNull()
        ->and($types->reason(''))->toBeNull();
});
