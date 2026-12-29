<?php

declare(strict_types=1);

use Filament\Actions\Exports\Jobs\CompleteExport;
use Filament\Actions\Exports\Jobs\ExportCsv;
use Filament\Actions\Exports\Jobs\PrepareCsvExport;
use Filament\Actions\Imports\Jobs\ImportCsv;
use Filament\Notifications\DatabaseNotification;

return [
    DatabaseNotification::class => 'Hinweis im Panel',
    ImportCsv::class => 'Dateiimport',
    PrepareCsvExport::class => 'Dateiexport',
    ExportCsv::class => 'Dateiexport',
    CompleteExport::class => 'Dateiexport',
];
