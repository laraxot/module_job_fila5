<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\ScheduleResource\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Modules\Job\Actions\Command\GetCommandsAction;
use Modules\Job\Actions\Schedule\RegisterDatabaseSchedulesAction;
use Modules\Job\Datas\CommandData;
use Modules\Job\Rules\Corn;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;
use Spatie\LaravelData\DataCollection;
use Webmozart\Assert\Assert;

/**
 * ScheduleForm Schema.
 */
class ScheduleForm extends XotBaseResourceForm
{
    /** @var DataCollection<int, CommandData>|null */
    protected static ?DataCollection $commands = null;

    /**
     * Get the form schema.
     *
     * @return array<string, Component>
     */
    public function getFormSchema(): array
    {
        if (static::$commands === null) {
            static::$commands = app(GetCommandsAction::class)->execute();
        }

        // Solo i comandi che lo scheduler eseguira' davvero (elenco chiuso, #1365).
        $commands_opts = static::$commands->toCollection()
            ->filter(static fn (CommandData $command): bool => RegisterDatabaseSchedulesAction::isAllowed($command->name))
            ->pluck('full_name', 'name')->toArray();

        return [
            'main_section' => Section::make([
                Select::make('command')
                    ->options(fn () => $commands_opts)
                    ->live()
                    ->searchable()
                    ->required()
                    ->columnSpanFull()
                    ->afterStateUpdated(function (Set $set, ?string $state): void {
                        if ($state === null || $state === '') {
                            $set('params', []);
                            $set('options_with_value', []);

                            return;
                        }
                        if (static::$commands === null) {
                            static::$commands = app(GetCommandsAction::class)->execute();
                        }
                        $command = static::$commands->toCollection()->firstWhere('name', $state);
                        if (! $command instanceof CommandData) {
                            $set('command', null);
                            $set('params', []);
                            $set('options_with_value', []);

                            return;
                        }
                        $params = $command->arguments;
                        $options_with_value = $command->options['withValue'] ?? [];
                        Assert::isArray($options_with_value);
                        $set('params', $params);
                        $set('options_with_value', $options_with_value);
                    }),
                Repeater::make('params')
                    ->defaultItems(0)
                    ->schema([
                        Hidden::make('name'),
                        $this->parameterValueField(),
                    ])
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false)
                    ->columnSpanFull(),
                Repeater::make('options_with_value')
                    ->defaultItems(0)
                    ->schema([
                        Hidden::make('name'),
                        Hidden::make('type')->default('string'),
                        $this->parameterValueField(),
                    ])
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false)
                    ->columnSpanFull(),
                TextInput::make('expression')
                    ->placeholder('* * * * *')
                    ->rules([new Corn])
                    ->required(),
                TagsInput::make('environments')->placeholder(null),
                TextInput::make('log_filename'),
                TextInput::make('webhook_before'),
                TextInput::make('webhook_after'),
                TextInput::make('email_output'),
                Toggle::make('sendmail_success'),
                Toggle::make('sendmail_error'),
                Toggle::make('log_success')->default(true),
                Toggle::make('log_error')->default(true),
                Toggle::make('even_in_maintenance_mode'),
                Toggle::make('without_overlapping'),
                Toggle::make('on_one_server'),
                Toggle::make('run_in_background'),
            ])->columns(2)->columnSpanFull()->inlineLabel(false),
        ];
    }

    private function parameterValueField(): TextInput
    {
        return TextInput::make('value')
            ->label(static function (Get $get): string {
                $name = $get('name');

                return is_string($name) ? $name : '';
            })
            ->required(static fn (Get $get): bool => (bool) $get('required'));
    }
}
