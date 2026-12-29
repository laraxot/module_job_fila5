<?php

declare(strict_types=1);

use Filament\Actions\Exports\Jobs\CompleteExport;
use Filament\Actions\Exports\Jobs\ExportCsv;
use Filament\Actions\Exports\Jobs\PrepareCsvExport;
use Filament\Actions\Imports\Jobs\ImportCsv;
use Filament\Notifications\DatabaseNotification;

return [
    DatabaseNotification::class => 'Avviso nel pannello',
    ImportCsv::class => 'Importazione da file',
    PrepareCsvExport::class => 'Esportazione su file',
    ExportCsv::class => 'Esportazione su file',
    CompleteExport::class => 'Esportazione su file',
];
