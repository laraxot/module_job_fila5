{{--
    Comandi di manutenzione, uno per riga: descrizione, comando esatto e pulsante «Esegui». Prima il comando era nel badge del
    pulsante, che Filament sovrappone all'angolo: i nomi lunghi coprivano l'etichetta.
    `$acts`: oggetti con name, label, danger, confirm e, se diverso da name, command.
    @see Modules\Job\Filament\Pages\JobStatus::getActs()
--}}
@props(['acts'])
<ul class="space-y-3">
    @foreach ($acts as $act)
        <li class="flex items-center justify-between gap-4">
            <span class="text-sm">
                <span class="font-medium">{{ $act->label }}</span>
                <br>
                <code class="text-xs text-gray-500">{{ $act->command ?? $act->name }}</code>
            </span>
            <x-filament::button
                wire:click="artisan('{{ $act->name }}')"
                :wire:confirm="$act->confirm"
                :color="$act->danger ? 'danger' : 'gray'"
                size="sm"
                wire:loading.attr="disabled"
            >
                {{ __('job::job_status.run') }}
                <span class="sr-only">{{ $act->label }}</span>
            </x-filament::button>
        </li>
    @endforeach
    {{ $slot }}
</ul>
