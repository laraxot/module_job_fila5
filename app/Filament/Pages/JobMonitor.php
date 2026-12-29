<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Pages;

use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\NavigationLabelTrait;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;

class JobMonitor extends XotBasePage
{
    // Etichetta, gruppo, icona e ordine nel menu dal file di lingua della pagina.
    use NavigationLabelTrait;

    // Ospita JobStatusWidget (comandi queue:*, solo super-admin): la pagina
    // stessa va chiusa come JobStatus/Scheduler, non solo il widget (#1315).
    use SuperAdminOnlyTrait;
}
