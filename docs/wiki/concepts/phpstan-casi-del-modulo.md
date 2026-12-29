---
title: "PHPStan, casi del modulo Job"
type: concept
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [phpstan]
qmd: "job phpstan casi del modulo"
---

# PHPStan, casi del modulo Job

<a id="phpstan-schedule-schema-return-type"></a>

## PHPStan Schedule Schema Return Type

Fonte `wiki/concepts/phpstan-schedule-schema-return-type.md`, tipo concept, aggiornata 2026-05-06.

### Problema

`CreateSchedule::getFormSchema()` deve dichiarare un ritorno preciso:

```php
array<Illuminate\Contracts\Support\Htmlable|string>
```

`ScheduleResource::getFormSchema()` puo' essere inferito come `array`, quindi
PHPStan non accetta un semplice ritorno diretto.

### Regola

Quando il metodo delega a una Resource e deve restringere il tipo:

1. verificare che il valore sorgente sia un array;
2. iterare ogni elemento;
3. accettare solo elementi `Htmlable` o `string`;
4. costruire una nuova lista tipizzata;
5. lanciare eccezione se il contratto runtime e' violato.

Non usare `@var` inline per sovrascrivere PHPStan senza validazione runtime.

### Esempio

```php
$components = [];

foreach ($res as $component) {
    if ($component instanceof Htmlable || is_string($component)) {
        $components[] = $component;

        continue;
    }

    throw new UnexpectedValueException(
        'Schedule schema accepts only Htmlable components or strings.',
    );
}

return $components;
```

### Gate eseguiti

- `./vendor/bin/phpstan analyse Modules/Job/app/Filament/Resources/ScheduleResource/Pages/CreateSchedule.php --configuration=phpstan.neon`: OK.
- `php tools/phpmd.phar Modules/Job/app/Filament/Resources/ScheduleResource/Pages/CreateSchedule.php text Modules/Job/phpmd.ruleset.xml`: OK, con deprecation interna del phar su Symfony/PHP 8.3.
- `./vendor/bin/phpinsights analyse Modules/Job/app/Filament/Resources/ScheduleResource/Pages/CreateSchedule.php --no-interaction --format=console`: 100/100/100/100.

<a id="phpstan-format-seconds-trait-probe"></a>

## PHPStan trait probe — FormatSeconds

Fonte `wiki/concepts/phpstan-format-seconds-trait-probe.md`, tipo concept, creata 2026-07-01, aggiornata 2026-07-01.

### Problema

`FormatSeconds` è usato da widget Filament (`JobStatsOverview`, `JobsWaitingOverview`) registrati via discovery. PHPStan segnala `trait.unused` sul file trait isolato.

### Soluzione

Probe host `app/Phpstan/FormatSecondsPhpstanProbe.php` registrato in `xotPhpstanTraitProbeClasses()` (`Modules/Xot/helpers/Helper.php`).

Pattern canonico Laraxot: **probe + registry**, non ignore globale in `phpstan.neon`.

### Chiamanti runtime

- `JobResource/Widgets/JobStatsOverview`
- `JobManagerResource/Widgets/JobStatsOverview`
- `JobsWaitingResource/Widgets/JobsWaitingOverview`
