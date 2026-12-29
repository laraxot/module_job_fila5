<?php

declare(strict_types=1);

use Filament\Actions\Exports\Jobs\CompleteExport;
use Filament\Actions\Exports\Jobs\ExportCsv;
use Filament\Actions\Exports\Jobs\PrepareCsvExport;
use Filament\Actions\Imports\Jobs\ImportCsv;
use Filament\Notifications\DatabaseNotification;

return [
    DatabaseNotification::class => 'Panel notice',
    ImportCsv::class => 'File import',
    PrepareCsvExport::class => 'File export',
    ExportCsv::class => 'File export',
    CompleteExport::class => 'File export',
];
