<?php

declare(strict_types=1);

namespace Modules\Job\Actions\Schedule;

use Cron\CronExpression;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule as LaravelSchedule;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Carbon;
use Illuminate\Support\ProcessUtils;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use InvalidArgumentException;
use Modules\Job\Filament\Resources\ScheduleResource\Tables\SchedulesTable;
use Modules\Job\Models\Schedule;
use Modules\Job\Models\ScheduleHistory;
use Spatie\QueueableAction\QueueableAction;
use Symfony\Component\Console\Command\Command;
use Throwable;

/**
 * Passa allo scheduler di Laravel le pianificazioni attive salvate a database (#1365).
 *
 * Girano solo i comandi dell'elenco chiuso `job.config.database_schedules.allowed_commands`: il pannello si apre anche a
 * `job::admin`, che non deve poter lanciare un comando qualsiasi. Anche le opzioni sono chiuse: valgono solo quelle
 * proprie del comando (`getNativeDefinition()`), non quelle globali di Artisan come `--env`, che sposterebbe
 * l'esecuzione su un altro ambiente. Una riga rotta si segnala e si salta, e un database irraggiungibile non ferma i
 * comandi pianificati nel codice.
 */
class RegisterDatabaseSchedulesAction
{
    use QueueableAction;

    /** Comandi artisan che leggono lo Schedule: solo per questi vale la pena interrogare il database. */
    public const array SCHEDULER_COMMANDS = ['schedule:run', 'schedule:list', 'schedule:test', 'schedule:finish'];

    /** `schedule_histories.output` e' un TEXT (64 KB). */
    private const int MAX_OUTPUT = 10000;

    public function execute(LaravelSchedule $scheduler): void
    {
        try {
            $rows = app(GetActiveSchedulesAction::class)->execute();
        } catch (Throwable $e) {
            report($e);

            return;
        }

        foreach ($rows as $row) {
            try {
                if (! self::isAllowed($row->command)) {
                    continue;
                }
                $this->register($scheduler, $row);
            } catch (Throwable $e) {
                report($e);
            }
        }
    }

    public static function isAllowed(string $command): bool
    {
        $allowed = config('job.config.database_schedules.allowed_commands');

        return is_array($allowed) && in_array($command, $allowed, true);
    }

    private function register(LaravelSchedule $scheduler, Schedule $row): void
    {
        // Lo Schedule di Laravel valuta il cron di tutti gli eventi insieme: uno non valido li fermerebbe tutti.
        if (! CronExpression::isValidExpression($row->expression)) {
            throw new InvalidArgumentException("Pianificazione {$row->id}: espressione cron non valida.");
        }

        $event = $scheduler->command($this->commandLine($row))
            ->cron($row->expression)
            ->environments(SchedulesTable::environments($row))
            ->createMutexNameUsing('job-schedule-'.$row->id);

        if ((bool) $row->without_overlapping) {
            $event->withoutOverlapping();
        }
        if ((bool) $row->on_one_server) {
            $event->onOneServer();
        }
        if ((bool) $row->even_in_maintenance_mode) {
            $event->evenInMaintenanceMode();
        }
        if ((bool) $row->run_in_background) {
            $event->runInBackground();
        }
        $this->recordHistory($event, $row);
    }

    /** Ogni valore passa da escapeArgument: `Schedule::command()` lascia com'e' quello che comincia per `--`. */
    private function commandLine(Schedule $row): string
    {
        $command = app(Kernel::class)->all()[$row->command] ?? null;
        if (! $command instanceof Command) {
            throw new InvalidArgumentException("Pianificazione {$row->id}: comando {$row->command} inesistente.");
        }

        $tokens = $this->options($row, $command);
        $arguments = array_map(static fn (mixed $param): string => self::value($param), array_values($row->params ?? []));
        while ($arguments !== [] && end($arguments) === '') {
            array_pop($arguments);
        }
        if ($arguments !== []) {
            $tokens = [...$tokens, '--', ...$arguments];
        }

        return implode(' ', [$row->command, ...array_map(ProcessUtils::escapeArgument(...), $tokens)]);
    }

    /** @return list<string> */
    private function options(Schedule $row, Command $command): array
    {
        $tokens = [];
        foreach ($row->options ?? [] as $key => $flag) {
            $tokens[] = '--'.(is_string($key) ? $key : self::value($flag));
        }
        foreach ($row->options_with_value ?? [] as $option) {
            $name = is_array($option) ? ($option['name'] ?? '') : '';
            $value = self::value($option);
            if ($value === '') {
                continue;
            }
            // Il modulo elenca anche le opzioni senza valore: li' il campo vale come interruttore.
            // Definizione nativa: le opzioni globali (`--env`, `--help`, ...) non sono del comando e non passano.
            if ($command->getNativeDefinition()->hasOption($name) && ! $command->getNativeDefinition()->getOption($name)->acceptValue()) {
                if (filter_var($value, FILTER_VALIDATE_BOOL)) {
                    $tokens[] = '--'.$name;
                }

                continue;
            }
            $tokens[] = '--'.$name.'='.$value;
        }
        foreach ($tokens as $token) {
            if (! $command->getNativeDefinition()->hasOption(Str::before(Str::after($token, '--'), '='))) {
                throw new InvalidArgumentException("Pianificazione {$row->id}: opzione {$token} sconosciuta per {$row->command}.");
            }
        }

        return $tokens;
    }

    private static function value(mixed $item): string
    {
        $value = is_array($item) ? ($item['value'] ?? null) : $item;

        return is_scalar($value) ? (string) $value : '';
    }

    private function recordHistory(Event $event, Schedule $row): void
    {
        if (! (bool) $row->log_success && ! (bool) $row->log_error) {
            return;
        }

        // In background `schedule:finish` gira in un altro processo: l'inizio non si conosce e vale l'ora di fine.
        $startedAt = null;
        $event->before(static function () use (&$startedAt): void {
            $startedAt = Carbon::now();
        });
        $event->thenWithOutput(static function (Stringable $output) use ($event, $row, &$startedAt): void {
            $failed = $event->exitCode !== 0;
            if (! (bool) ($failed ? $row->log_error : $row->log_success)) {
                return;
            }
            (new ScheduleHistory)->forceFill([
                'schedule_id' => (int) $row->id,
                'command' => $row->command,
                'params' => $row->params,
                'options' => $row->options_with_value,
                'output' => ($failed ? "[exit {$event->exitCode}] " : '').Str::limit((string) $output, self::MAX_OUTPUT),
                'created_at' => $startedAt ?? Carbon::now(),
            ])->save();
        });
    }
}
