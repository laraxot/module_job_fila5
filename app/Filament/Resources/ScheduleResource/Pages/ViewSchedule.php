<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\ScheduleResource\Pages;

use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Modules\Job\Filament\Resources\ScheduleResource;
use Modules\Job\Models\ScheduleHistory;
use Modules\Xot\Filament\Resources\Pages\XotBaseResourcePage;

/**
 * Storico delle esecuzioni di una pianificazione: una riga per esecuzione, la piu' recente in alto.
 */
class ViewSchedule extends XotBaseResourcePage implements HasTable
{
    use InteractsWithTable;

    protected static string $resource = ScheduleResource::class;

    /**
     * Le pagine su misura devono risolvere il record da sole: senza, Filament risponde 404 a ogni clic su «Visualizza».
     */
    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getTitle(): string
    {
        return __('job::schedule.resource.history');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            EmbeddedTable::make(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => ScheduleHistory::query()->where('schedule_id', $this->getRecord()->getKey()))
            ->defaultSort('created_at', 'desc')
            ->columns([
                'created_at' => TextColumn::make('created_at')
                    ->label(__('job::schedule.fields.history_started_at.label'))
                    ->dateTime()
                    ->sortable(),
                'updated_at' => TextColumn::make('updated_at')
                    ->label(__('job::schedule.fields.history_finished_at.label'))
                    ->dateTime()
                    ->sortable(),
                'command' => TextColumn::make('command')
                    ->label(__('job::schedule.fields.command.label'))
                    ->searchable(),
                'output' => TextColumn::make('output')
                    ->label(__('job::schedule.fields.history_output.label'))
                    ->wrap()
                    ->lineClamp(6),
            ])
            ->emptyStateHeading(__('job::schedule.messages.history_empty.label'))
            // Le righe le scrive RegisterDatabaseSchedulesAction, secondo gli interruttori «registra successi/errori» (#1365).
            ->emptyStateDescription(__('job::schedule.messages.history_empty.description'));
    }
}
