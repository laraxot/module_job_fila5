<?php

declare(strict_types=1);

namespace Modules\Job\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Job\Models\FailedImportRow;
use Modules\Job\Models\Import;

/**
 * Riga scartata da un'importazione (`failed_import_rows`): dati della riga ed errore di validazione.
 *
 * @extends Factory<FailedImportRow>
 *
 * @see Modules/Job/docs/admin-panel-pages.md
 */
class FailedImportRowFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<FailedImportRow>
     */
    protected $model = FailedImportRow::class;

    /**
     * `import_id` ha la chiave esterna verso `imports`: senza importazione la riga non si inserisce.
     *
     * @return array<string, mixed>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function definition(): array
    {
        return [
            'import_id' => Import::factory(),
            'data' => ['name' => fake()->randomElement(['Azienda Test Uno', 'Azienda Test Due']), 'city' => fake()->randomElement(['Comune Test Uno', 'Comune Test Due'])],
            'validation_error' => 'Il campo email non è un indirizzo valido.',
        ];
    }
}
