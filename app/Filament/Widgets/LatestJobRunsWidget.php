<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Widgets;

use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\Job\Filament\Resources\JobManagerResource;
use Modules\Job\Filament\Resources\JobManagerResource\Tables\JobManagersTable;
use Modules\Job\Models\JobManager;
use Modules\Xot\Filament\Widgets\XotBaseTableWidget;
use Override;

/**
 * Ultime esecuzioni dei job nel Job Monitor: job, esito come badge, partenza, durata. L'elenco completo, con filtri,
 * e' la risorsa delle esecuzioni ("Vedi tutte").
 *
 * @see Modules/Job/docs/admin-panel-pages.md
 */
class LatestJobRunsWidget extends XotBaseTableWidget
{
    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    /**
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    #[Override]
    public function table(Table $table): Table
    {
        return $table
            ->query(JobManager::query()->latest('started_at')->limit(8))
            ->heading((string) __('job::job_monitor.runs.heading'))
            ->columns([
                TextColumn::make('name')
                    ->label((string) __('job::job_monitor.columns.job'))
                    ->formatStateUsing(static fn (?string $state): string => class_basename((string) $state))
                    ->tooltip(static fn (JobManager $record): ?string => $record->name)
                    ->weight('medium')
                    ->placeholder('—'),
                TextColumn::make('status')
                    ->label((string) __('job::job_monitor.columns.status'))
                    ->state(static fn (JobManager $record): string => $record->status)
                    ->formatStateUsing(static function (string $state): string {
                        $label = __('job::job_managers.states.'.$state);

                        return is_string($label) ? $label : $state;
                    })
                    ->color(static fn (string $state): string => match ($state) {
                        'succeeded' => 'success',
                        'failed' => 'danger',
                        default => 'primary',
                    })
                    ->badge(),
                TextColumn::make('started_at')
                    ->label((string) __('job::job_monitor.columns.started_at'))
                    ->since()
                    ->dateTimeTooltip()
                    ->placeholder('—'),
                TextColumn::make('duration')
                    ->label((string) __('job::job_monitor.columns.duration'))
                    ->state(static fn (JobManager $record): ?string => JobManagersTable::duration($record))
                    ->placeholder('—'),
            ])
            ->recordActions([])
            ->headerActions([
                Action::make('all')
                    ->label((string) __('job::job_monitor.actions.view_all_runs'))
                    ->color('gray')
                    ->url(static fn (): string => JobManagerResource::getUrl('index')),
            ])
            ->stackedOnMobile()
            ->paginated(false)
            ->emptyStateIcon('heroicon-o-play-circle')
            ->emptyStateHeading((string) __('job::job_monitor.runs.empty'))
            ->emptyStateDescription((string) __('job::job_monitor.runs.empty_description'));
    }

    /**
     * Riquadro di sola consultazione: niente selezione multipla ne' azioni di massa.
     *
     * @return array<string, never>
     */
    #[Override]
    public function getTableBulkActions(): array
    {
        return [];
    }
}
