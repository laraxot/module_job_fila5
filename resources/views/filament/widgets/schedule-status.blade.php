<?php

declare(strict_types=1);

?>
<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">{{ __('job::schedule_status_widget.sections.status.title') }}</x-slot>

        @if ($out !== '')
            <pre class="overflow-auto whitespace-pre-wrap text-xs">{{ $out }}</pre>
        @endif

        <div class="flex flex-wrap gap-2">
            @foreach ($this->getAllowedCommands() as $cmd)
                <x-filament::button wire:click="artisan('{{ $cmd }}')" color="gray" size="sm">
                    {{ $cmd }}
                </x-filament::button>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
