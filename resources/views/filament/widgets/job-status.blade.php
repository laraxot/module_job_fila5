<?php

declare(strict_types=1);

?>
<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">{{ __('job::job_status_widget.sections.status.title') }}</x-slot>

        <div class="space-y-6">
            <div class="flex flex-wrap gap-2">
                @foreach ($this->getCounters() as $key => $count)
                    <x-filament::badge :color="$key === 'failed_jobs' && $count > 0 ? 'danger' : 'gray'">
                        {{ __('job::job_status_widget.counters.'.$key) }}: {{ $count }}
                    </x-filament::badge>
                @endforeach
            </div>

            @if ($out !== '')
                <pre class="overflow-auto whitespace-pre-wrap text-xs">{{ $out }}</pre>
            @endif
        </div>
    </x-filament::section>

    <x-filament::section style="margin-top: 1.5rem;">
        <x-slot name="heading">{{ __('job::job_status.commands_heading') }}</x-slot>

        <div class="space-y-6">
            <div>
                <label for="job-status-connection" class="fi-fo-field-label-content">{{ __('job::job_status_widget.fields.connection.label') }}</label>
                <x-filament::input.wrapper>
                    <x-filament::input.select id="job-status-connection" aria-describedby="job-status-connection-help" wire:model.lazy="form_data.conn">
                        @foreach ($this->getAllowedConnections() as $connection)
                            <option value="{{ $connection }}">{{ $connection }}</option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
                <p id="job-status-connection-help" class="text-sm text-gray-500">{{ __('job::job_status_widget.fields.connection.helper_text') }}</p>
            </div>

            <x-job::command-list :acts="$this->getActs()">
                <li class="flex items-center justify-between gap-4">
                    <span class="text-sm font-medium">{{ __('job::job_status_widget.actions.dummy.label') }}</span>
                    <x-filament::button
                        wire:click="dummyAction"
                        :wire:confirm="__('job::job_status_widget.actions.dummy.confirm')"
                        color="gray"
                        size="sm"
                    >
                        {{ __('job::job_status.run') }}
                        <span class="sr-only">{{ __('job::job_status_widget.actions.dummy.label') }}</span>
                    </x-filament::button>
                </li>
            </x-job::command-list>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
