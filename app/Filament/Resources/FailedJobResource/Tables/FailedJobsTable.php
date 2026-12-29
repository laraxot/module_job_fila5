<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\FailedJobResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Modules\Job\Actions\DescribeFailedJobAction;
use Modules\Job\Actions\DescribeJobTypeAction;
use Modules\Job\Actions\FailedJob\DiscardFailedJobsAction;
use Modules\Job\Actions\FailedJob\RetryFailedJobsAction;
use Modules\Job\Filament\Resources\FailedJobResource;
use Modules\Job\Models\FailedJob;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Actions\User\GetUserIdsVisibleToViewerAction;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

/**
 * Failed job leggibili (story Job 0030): quando, che job e per chi, che errore e cosa fare.
 * Payload ed eccezione grezzi restano nella scheda, sezione «Dettagli tecnici».
 */
class FailedJobsTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'failed_at' => TextColumn::make('failed_at')
                ->since()
                ->grow(false)
                ->dateTimeTooltip('d/m/Y H:i:s')
                ->sortable(),
            'job' => TextColumn::make('job')
                ->state(static fn (FailedJob $record): string => self::describe($record)['label'])
                ->description(static fn (FailedJob $record): ?string => self::targetLine($record))
                ->weight('medium')
                ->grow(false)
                ->searchable(query: static fn (Builder $query, string $search): Builder => $query->where('payload', 'like', '%'.$search.'%')),
            'error' => TextColumn::make('error')
                // Prima il motivo in parole; il messaggio tecnico sta nella scheda, o qui se non c'e' altro da dire.
                ->state(static fn (FailedJob $record): string => self::hintText($record) ?? self::describe($record)['message'])
                ->wrap()
                ->grow()
                ->limit(180)
                ->tooltip(static fn (FailedJob $record): string => self::describe($record)['message'])
                ->searchable(query: static fn (Builder $query, string $search): Builder => $query->where('exception', 'like', '%'.$search.'%')),
            'exception_class' => TextColumn::make('exception_class')
                ->state(static fn (FailedJob $record): string => self::describe($record)['exception'])
                ->badge()
                ->color('danger')
                ->toggleable(isToggledHiddenByDefault: true),
            'queue' => TextColumn::make('queue')->toggleable(isToggledHiddenByDefault: true),
            'connection' => TextColumn::make('connection')->toggleable(isToggledHiddenByDefault: true),
            'uuid' => TextColumn::make('uuid')->copyable()->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<int|string, Action|ActionGroup>
     */
    public function getTableActions(): array
    {
        return [
            'retry' => Action::make('retry')
                ->icon('heroicon-o-arrow-path')
                ->button()
                ->tooltip(__('job::failed_jobs.actions.retry.tooltip'))
                ->requiresConfirmation()
                ->modalDescription(__('job::failed_jobs.actions.retry.confirm'))
                ->visible(static fn (FailedJob $record): bool => self::canOperate() && filled($record->uuid))
                ->action(static function (FailedJob $record): void {
                    self::notifyResult('retry', app(RetryFailedJobsAction::class)->execute(self::keys([$record])));
                }),
            // Niente «Modifica»: una riga di `failed_jobs` la scrive la coda, si legge, si ritenta o si scarta.
            ...array_diff_key(parent::getTableActions(), ['edit' => true]),
            'delete' => DeleteAction::make()
                ->iconButton()
                ->tooltip((string) __('filament-actions::delete.single.label'))
                ->modalDescription(__('job::failed_jobs.actions.delete_selected.confirm'))
                ->visible(static fn (): bool => self::canOperate())
                ->using(static fn (FailedJob $record): bool => app(DiscardFailedJobsAction::class)->execute(self::keys([$record])) > 0),
        ];
    }

    /**
     * @return array<string, Action>
     */
    public function getTableHeaderActions(): array
    {
        return [
            'retry_all' => Action::make('retry_all')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->requiresConfirmation()
                ->modalDescription(__('job::failed_jobs.actions.retry_all.confirm'))
                ->visible(static fn (): bool => self::canOperate())
                ->action(static function (): void {
                    self::notifyResult('retry_all', app(RetryFailedJobsAction::class)->execute());
                }),
            'delete_all' => Action::make('delete_all')
                ->icon('heroicon-o-trash')
                ->requiresConfirmation()
                ->modalDescription(__('job::failed_jobs.actions.delete_all.confirm'))
                ->color('danger')
                ->link()
                ->visible(static fn (): bool => self::canOperate())
                ->action(static function (): void {
                    self::notifyResult('delete_all', app(DiscardFailedJobsAction::class)->execute());
                }),
        ];
    }

    /**
     * Azioni sui job selezionati: con i filtri per tipo e per data si ritentano, per esempio, solo gli inviti di ieri.
     *
     * @return array<int|string, BulkAction>
     */
    #[Override]
    public function getTableBulkActions(): array
    {
        return [
            'retry_selected' => BulkAction::make('retry_selected')
                ->icon('heroicon-o-arrow-path')
                ->requiresConfirmation()
                ->modalDescription(__('job::failed_jobs.actions.retry_selected.confirm'))
                ->visible(static fn (): bool => self::canOperate())
                ->deselectRecordsAfterCompletion()
                ->action(static function (Collection $records): void {
                    self::notifyResult('retry_selected', app(RetryFailedJobsAction::class)->execute(self::keys($records)));
                }),
            'delete_selected' => BulkAction::make('delete_selected')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalDescription(__('job::failed_jobs.actions.delete_selected.confirm'))
                ->visible(static fn (): bool => self::canOperate())
                ->deselectRecordsAfterCompletion()
                ->action(static function (Collection $records): void {
                    self::notifyResult('delete_selected', app(DiscardFailedJobsAction::class)->execute(self::keys($records)));
                }),
        ];
    }

    /**
     * Stesso perimetro dell'elenco (`FailedJobResource::getEloquentQuery()`): i job falliti non hanno un gestore, quindi
     * li ritenta o li scarta solo il super-admin. Prima `job::admin` vedeva zero righe ma i pulsanti sopra la tabella
     * agivano su tutte (#1343).
     */
    private static function canOperate(): bool
    {
        return app(GetUserIdsVisibleToViewerAction::class)->execute() === null;
    }

    /**
     * @param  iterable<mixed>  $records
     * @return list<string>
     */
    private static function keys(iterable $records): array
    {
        $keys = [];
        foreach ($records as $record) {
            if ($record instanceof FailedJob && is_scalar($record->getKey())) {
                $keys[] = (string) $record->getKey();
            }
        }

        return $keys;
    }

    /** Dice quanti job ha toccato davvero: zero non e' un successo (es. un altro operatore li ha gia' ritentati). */
    private static function notifyResult(string $action, int $count): void
    {
        $notification = Notification::make();

        if ($count === 0) {
            $notification->warning()->title(__('job::failed_jobs.actions.nothing_done'))->send();

            return;
        }

        $notification->success()
            ->title(__('job::failed_jobs.actions.'.$action.'.done'))
            ->body(__('job::failed_jobs.actions.count', ['count' => $count]))
            ->send();
    }

    /**
     * @return array{job: string, label: string, target: string|null, subject: string|null, exception: string, message: string, location: string|null, frames: list<string>, hint: string|null, reason: string|null}
     */
    public static function describe(FailedJob $record): array
    {
        /** @var array<string, array{job: string, label: string, target: string|null, subject: string|null, exception: string, message: string, location: string|null, frames: list<string>, hint: string|null, reason: string|null}> $cache */
        static $cache = [];
        $key = is_scalar($record->getKey()) ? (string) $record->getKey() : spl_object_hash($record);

        return $cache[$key] ??= app(DescribeFailedJobAction::class)->execute($record);
    }

    private static function targetLine(FailedJob $record): ?string
    {
        $info = self::describe($record);
        $parts = array_filter([$info['subject'] !== null ? '«'.$info['subject'].'»' : null, $info['target']]);

        return $parts === [] ? null : implode(' → ', $parts);
    }

    public static function hintText(FailedJob $record): ?string
    {
        ['hint' => $hint, 'reason' => $reason] = self::describe($record);
        if ($reason !== null) {
            return $reason;
        }

        $text = $hint === null ? null : __('job::failed_jobs.hints.'.$hint);

        return is_string($text) ? $text : null;
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('job::failed_jobs.table.empty_heading'))
            ->emptyStateDescription(__('job::failed_jobs.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * @return array<string, BaseFilter>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'queue' => SelectFilter::make('queue')
                ->label(__('job::failed_jobs.filters.queue.label'))
                ->options(static fn (): array => FailedJob::query()->distinct()->whereNotNull('queue')->orderBy('queue')->pluck('queue', 'queue')->toArray())
                ->multiple(),
            'connection' => SelectFilter::make('connection')
                ->label(__('job::failed_jobs.filters.connection.label'))
                ->options(static fn (): array => FailedJob::query()->distinct()->whereNotNull('connection')->orderBy('connection')->pluck('connection', 'connection')->toArray())
                ->multiple(),
            'job_type' => SelectFilter::make('job_type')
                ->label(__('job::failed_jobs.filters.job_type.label'))
                ->options(static fn (): array => self::jobTypeOptions())
                ->multiple()
                ->query(static function (Builder $query, array $data): Builder {
                    $values = $data['values'] ?? [];

                    return is_array($values) && $values !== [] ? $query->whereIn('payload->displayName', $values) : $query;
                }),
            'failed_at' => Filter::make('failed_at')
                ->form([
                    'failed_from' => DatePicker::make('failed_from')->label(__('job::failed_jobs.filters.failed_at.from')),
                    'failed_until' => DatePicker::make('failed_until')->label(__('job::failed_jobs.filters.failed_at.until')),
                ])
                ->query(static function (Builder $query, array $data): Builder {
                    $from = SafeStringCastAction::cast($data['failed_from'] ?? null);
                    $until = SafeStringCastAction::cast($data['failed_until'] ?? null);

                    return $query
                        ->when($from !== '', static fn (Builder $q): Builder => $q->whereDate('failed_at', '>=', $from))
                        ->when($until !== '', static fn (Builder $q): Builder => $q->whereDate('failed_at', '<=', $until));
                }),
        ];
    }

    /**
     * I tipi dei job falliti visibili, col nome che si legge in tabella. Due classi con lo stesso nome restano distinte.
     *
     * @return array<string, string>
     */
    private static function jobTypeOptions(): array
    {
        $options = [];
        $types = FailedJobResource::getEloquentQuery()->toBase()->select('payload->displayName as job_type')->distinct()->pluck('job_type');
        foreach ($types as $type) {
            if (is_string($type) && $type !== '') {
                $options[$type] = app(DescribeJobTypeAction::class)->label($type);
            }
        }
        foreach (array_keys(array_filter(array_count_values($options), static fn (int $n): bool => $n > 1)) as $shared) {
            foreach (array_keys($options, $shared, true) as $type) {
                $options[$type] .= ' ('.class_basename($type).')';
            }
        }
        asort($options);

        return $options;
    }
}
