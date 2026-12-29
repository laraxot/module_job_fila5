<?php

declare(strict_types=1);

namespace Modules\Job\Actions;

use Illuminate\Support\Str;
use Spatie\QueueableAction\QueueableAction;

/**
 * Nome e motivo in parole semplici per la classe di un job e di un errore.
 *
 * Il modulo Job non conosce gli altri moduli: ognuno descrive le proprie classi nei suoi file di lingua, con il nome
 * completo della classe come chiave. `Modules\Blog\Actions\PublishAction` si cerca in `blog::job_types`, un errore in
 * `blog::job_errors`; le classi di Laravel e Filament stanno in `job::job_types`. Senza voce resta il nome della classe.
 */
class DescribeJobTypeAction
{
    use QueueableAction;

    public function execute(string $class): string
    {
        return $this->label($class);
    }

    public function label(string $class): string
    {
        return $this->line($class, 'job_types') ?? class_basename($class);
    }

    public function reason(string $exceptionClass): ?string
    {
        return $this->line($exceptionClass, 'job_errors');
    }

    private function line(string $class, string $file): ?string
    {
        $module = Str::startsWith($class, 'Modules\\') ? Str::lower(Str::betweenFirst($class, 'Modules\\', '\\')) : 'job';
        $lines = trans($module.'::'.$file);
        $line = is_array($lines) ? ($lines[$class] ?? null) : null;

        return is_string($line) && $line !== '' ? $line : null;
    }
}
