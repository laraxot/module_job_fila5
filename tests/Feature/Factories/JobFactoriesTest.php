<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Modules\Job\Models\Export;
use Modules\Job\Models\FailedImportRow;
use Modules\Job\Models\FailedJob;
use Modules\Job\Models\Import;
use Modules\Job\Models\Job;
use Modules\Job\Models\JobBatch;
use Modules\Job\Models\JobManager;
use Modules\Job\Tests\TestCase;

/*
 * Ogni factory del monitor job crea un record che si rilegge: le colonne sono quelle delle migrazioni.
 * Doc: Modules/Job/docs/admin-panel-pages.md
 */
uses(TestCase::class);

it('crea e rilegge un record con la factory', function (Factory $factory): void {
    /** @var Factory<Model> $factory */
    $record = $factory->createOne();

    $stored = $record->newQuery()->whereKey($record->getKey())->first();

    expect($stored)->toBeInstanceOf($record::class)
        ->and($stored?->is($record))->toBeTrue();
})->with([
    'job falliti' => [fn (): Factory => FailedJob::factory()],
    'esecuzioni dei job' => [fn (): Factory => JobManager::factory()],
    'esportazioni' => [fn (): Factory => Export::factory()],
    'importazioni' => [fn (): Factory => Import::factory()],
    'righe scartate' => [fn (): Factory => FailedImportRow::factory()],
    'lotti' => [fn (): Factory => JobBatch::factory()],
    'job in coda' => [fn (): Factory => Job::factory()],
]);

it('salva il job fallito con payload leggibile e senza timestamp di Eloquent', function (): void {
    $failed = FailedJob::factory()->create();
    $stored = FailedJob::query()->whereKey($failed->getKey())->firstOrFail();

    expect($stored->payload)->toHaveKey('displayName')
        ->and($stored->failed_at)->not->toBeNull()
        ->and($stored->timestamps)->toBeFalse();
});

it('registra gli stati delle esecuzioni dei job', function (): void {
    expect(JobManager::factory()->create()->status)->toBe('succeeded')
        ->and(JobManager::factory()->failed()->create()->status)->toBe('failed')
        ->and(JobManager::factory()->running()->create()->status)->toBe('running');
});

it('salva le date dei lotti e dei job in coda come interi Unix', function (): void {
    $batch = JobBatch::factory()->failing()->create();
    $job = Job::factory()->reserved()->create();

    $batchRow = $batch->getConnection()->table($batch->getTable())->where('id', $batch->getKey())->first();
    $jobRow = $job->getConnection()->table($job->getTable())->where('id', $job->getKey())->first();

    expect(is_object($batchRow) && is_numeric($batchRow->created_at))->toBeTrue()
        ->and(is_object($jobRow) && is_numeric($jobRow->created_at))->toBeTrue()
        ->and(JobBatch::query()->whereKey($batch->getKey())->firstOrFail()->hasFailures())->toBeTrue()
        ->and(Job::query()->whereKey($job->getKey())->firstOrFail()->status)->toBe('running');
});
