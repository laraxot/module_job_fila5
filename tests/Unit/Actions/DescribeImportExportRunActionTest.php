<?php

declare(strict_types=1);

use Illuminate\Support\Carbon;
use Modules\Job\Actions\DescribeImportExportRunAction;
use Modules\Job\Filament\Resources\FailedImportRowResource\Tables\FailedImportRowsTable;
use Modules\Job\Models\Export;
use Modules\Job\Models\Import;
use Modules\Job\Tests\TestCase;
<<<<<<< .merge_file_8WsrA2
<<<<<<< HEAD
use Modules\Quaeris\Filament\Imports\ContactImporter;
=======
use Modules\Progressioni\Filament\Imports\CedDiffImporter;
>>>>>>> laraxot/dev
=======
<<<<<<< .merge_file_qfWAwW
<<<<<<< .merge_file_BMM1Pu
<<<<<<< .merge_file_JPsGix
use Modules\TechPlanner\Filament\Imports\ClientImporter;
=======
use Modules\Progressioni\Filament\Imports\CedDiffImporter;
>>>>>>> .merge_file_XT8x1g
=======
use Modules\Quaeris\Filament\Imports\ContactImporter;
>>>>>>> .merge_file_sKBg7C
=======
use Modules\Quaeris\Filament\Imports\ContactImporter;
>>>>>>> .merge_file_7elWT2
>>>>>>> .merge_file_FVHo7K

uses(TestCase::class);

/*
 * Le pagine Importazioni/Esportazioni mostravano una colonna `name` inesistente: ora esito, righe scartate, durata e
 * dati di destinazione si ricavano dalle colonne vere (`completed_at`, contatori, `importer`/`exporter`).
 */
/**
 * @param  array<string, mixed>  $attributes
 */
function importRunLike(array $attributes): Import
{
<<<<<<< HEAD
    $import = new Import();
    $import->setRawAttributes($attributes + [
        'id' => 1,
        'file_name' => 'Clienti_data.csv',
<<<<<<< .merge_file_qfWAwW
<<<<<<< .merge_file_BMM1Pu
<<<<<<< .merge_file_JPsGix
        'importer' => ClientImporter::class,
=======
        'importer' => CedDiffImporter::class,
>>>>>>> .merge_file_XT8x1g
=======
        'importer' => ContactImporter::class,
>>>>>>> .merge_file_sKBg7C
=======
        'importer' => ContactImporter::class,
<<<<<<< .merge_file_8WsrA2
=======
    $import = new Import;
    $import->setRawAttributes($attributes + [
        'id' => 1,
        'file_name' => 'Clienti_data.csv',
        'importer' => CedDiffImporter::class,
>>>>>>> laraxot/dev
=======
>>>>>>> .merge_file_7elWT2
>>>>>>> .merge_file_FVHo7K
        'total_rows' => 691,
        'processed_rows' => 691,
        'successful_rows' => 691,
        'created_at' => '2025-01-02 15:21:17',
        'completed_at' => '2025-01-02 15:21:40',
        'user_type' => null,
        'user_id' => null,
    ]);

    return $import;
}

test('a completed import with every row imported is completed, with its duration', function (): void {
    Carbon::setLocale('it');
    $info = app(DescribeImportExportRunAction::class)->execute(importRunLike([]));

    expect($info['status'])->toBe('completed')
        ->and($info['failed'])->toBe(0)
        ->and($info['successful'])->toBe(691)
        ->and($info['total'])->toBe(691)
        ->and($info['duration'])->toBe('23 secondi')
<<<<<<< HEAD
        ->and($info['processor'])->toBe('ContactImporter');
=======
        ->and($info['processor'])->toBe('CedDiffImporter');
>>>>>>> laraxot/dev
});

test('rows not imported are total minus successful, like Filament getFailedRowsCount()', function (): void {
    $info = app(DescribeImportExportRunAction::class)->execute(importRunLike(['successful_rows' => 680]));

    expect($info['status'])->toBe('completed_with_failures')
        ->and($info['failed'])->toBe(11);
});

test('without completed_at the run is not completed and has no duration', function (): void {
    $info = app(DescribeImportExportRunAction::class)->execute(importRunLike(['completed_at' => null, 'processed_rows' => 100]));

    expect($info['status'])->toBe('not_completed')
        ->and($info['duration'])->toBeNull()
        ->and($info['processed'])->toBe(100);
});

test('exports are described with the same columns', function (): void {
<<<<<<< HEAD
    $export = new Export();
=======
    $export = new Export;
>>>>>>> laraxot/dev
    $export->setRawAttributes(['exporter' => 'Not\\An\\Exporter', 'total_rows' => 5, 'processed_rows' => 5, 'successful_rows' => 5, 'completed_at' => null, 'created_at' => null]);

    $info = app(DescribeImportExportRunAction::class)->execute($export);

    expect($info['status'])->toBe('not_completed')
        ->and($info['subject'])->toBeNull()
        ->and($info['processor'])->toBe('Exporter');
});

test('the subject is the model declared by the importer', function (): void {
<<<<<<< .merge_file_8WsrA2
<<<<<<< HEAD
    $subject = app(DescribeImportExportRunAction::class)->subject(ContactImporter::class);
=======
    $subject = app(DescribeImportExportRunAction::class)->subject(CedDiffImporter::class);
>>>>>>> laraxot/dev
=======
<<<<<<< .merge_file_qfWAwW
<<<<<<< .merge_file_BMM1Pu
<<<<<<< .merge_file_JPsGix
    $subject = app(DescribeImportExportRunAction::class)->subject(ClientImporter::class);
=======
    $subject = app(DescribeImportExportRunAction::class)->subject(CedDiffImporter::class);
>>>>>>> .merge_file_XT8x1g
=======
    $subject = app(DescribeImportExportRunAction::class)->subject(ContactImporter::class);
>>>>>>> .merge_file_sKBg7C
=======
    $subject = app(DescribeImportExportRunAction::class)->subject(ContactImporter::class);
>>>>>>> .merge_file_7elWT2
>>>>>>> .merge_file_FVHo7K

    expect($subject)->toBeString()->not->toBe('');
});

test('a run without user_id has no user', function (): void {
    expect(app(DescribeImportExportRunAction::class)->user(importRunLike([])))
        ->toBe(['state' => 'none', 'name' => null, 'id' => null]);
});

test('a failed import row reads as header: value pairs', function (): void {
    expect(FailedImportRowsTable::dataSummary(['ragione_sociale' => 'Rossi srl', 'email' => '', 'cap' => 35100]))
        ->toBe('ragione_sociale: Rossi srl · email: — · cap: 35100')
        ->and(FailedImportRowsTable::dataSummary([]))->toBeNull()
        ->and(FailedImportRowsTable::dataSummary(null))->toBeNull();
});
