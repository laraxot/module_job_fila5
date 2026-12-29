<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Widgets;

use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;
use Modules\Xot\Filament\Widgets\XotBaseWidget;

/**
 * Stato dei worker della coda, in sola lettura (quaeris-tv/base_quaeris_fila5#1332).
 *
 * Prima il pulsante «Avvia/ferma» lanciava `php artisan queue:listen` dentro la richiesta Livewire e restava in un
 * ciclo finche' il processo viveva: la richiesta non finiva mai, ogni clic aggiungeva un ascoltatore della coda con
 * l'utente del server web, e chiudere la pagina non lo fermava. I worker si avviano e si fermano sul server
 * (supervisor o systemd), mai dal browser: qui si dice solo questo.
 */
class QueueListenWidget extends XotBaseWidget
{
    use SuperAdminOnlyTrait;

    protected int|string|array $columnSpan = 'full';

    /** Nascosto ai non super-admin anche quando un pannello scopre il widget da solo. */
    public static function canView(): bool
    {
        return static::canAccess();
    }
}
