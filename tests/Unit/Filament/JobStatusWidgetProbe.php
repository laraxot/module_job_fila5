<?php

declare(strict_types=1);

namespace Modules\Job\Tests\Unit\Filament;

use Modules\Job\Filament\Widgets\JobStatusWidget;

final class JobStatusWidgetProbe extends JobStatusWidget
{
    public string $probeEnvFile = '';

<<<<<<< HEAD
    public function __construct() {}
=======
    public function __construct()
    {
    }
>>>>>>> laraxot/dev

    protected function envFilePath(): string
    {
        return $this->probeEnvFile;
    }
}
