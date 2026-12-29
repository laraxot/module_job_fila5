<?php

declare(strict_types=1);
?>
{{-- Sola lettura (#1332): i worker della coda si gestiscono sul server, non dal browser. --}}
<x-filament-widgets::widget>
    <x-filament::section :heading="__('job::common.queue_workers.heading')">
        <p>{{ __('job::common.queue_workers.server_managed') }}</p>
    </x-filament::section>
</x-filament-widgets::widget>
