<?php

declare(strict_types=1);
?>
<x-filament::page>
    {{-- Comandi verificati sul server (story Job 0031): descrizione, comando esatto, conferma per chi cancella o avvia processi. --}}
    <x-filament::section>
        <x-slot name="heading">{{ __('job::job_status.commands_heading') }}</x-slot>
        <x-job::command-list :acts="$acts" />
    </x-filament::section>
    @if ($out !== '')
        <x-filament::section>
            <x-slot name="heading">{{ __('job::job_status.output') }}</x-slot>
            <pre class="overflow-auto whitespace-pre-wrap text-xs">{{ $out }}</pre>
        </x-filament::section>
    @endif
</x-filament::page>
