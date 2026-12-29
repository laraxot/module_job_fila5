<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Widgets;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Modules\Job\Actions\DummyAction;
use Modules\Job\Filament\Pages\JobStatus;
use Modules\Job\Models\FailedJob;
use Modules\Job\Models\Job;
use Modules\Job\Models\JobBatch;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;
use Modules\Xot\Filament\Widgets\XotBaseWidget;
use Webmozart\Assert\Assert;

use function Safe\preg_match;
use function Safe\putenv;

/**
 * Gemello Filament del ritirato Http\Livewire\Job\Status.
 *
 * Monta la stessa dashboard (contatori queue, selettore connessione,
 * comandi queue:*, dummy action) dentro Modules\Job\Filament\Pages\JobMonitor,
 * sostituendo il tag <livewire:job.status>.
 */
class JobStatusWidget extends XotBaseWidget
{
    use SuperAdminOnlyTrait;

    /** @var array<string, string> */
    public array $form_data = [];

    public string $out = '';

    #[Locked]
    public string $old_value = '';

    protected int|string|array $columnSpan = 'full';

    /**
     * Solo letture: aprire la pagina e' una GET e non deve avviare processi. Prima chiamava `worker:check`, che lancia un
     * worker della coda se non ne trova uno (quaeris-tv/base_quaeris_fila5#1332); ora i worker
     * si gestiscono solo sul server.
     *
     * @see JobStatus
     */
    public function mount(): void
    {
        Artisan::call('queue:monitor', ['queues' => 'default,queue01,emails']);
        $this->out = trim(Artisan::output(), "\n");

        $queueConn = $this->currentQueueConnection();

        $this->old_value = $queueConn;
        $this->form_data['conn'] = $queueConn;
    }

    /**
     * Connessione della coda in uso. Dalla config, non da getenv(): con la config in cache (produzione) il .env non entra
     * nel processo e getenv('QUEUE_CONNECTION') è false — la pagina JobMonitor andava in errore (story Job 0031).
     */
    protected function currentQueueConnection(): string
    {
        $connection = config('queue.default');

        return is_string($connection) ? $connection : '';
    }

    /**
     * Nascosto ai non super-admin quando il widget e' registrato in un pannello/dashboard.
     */
    public static function canView(): bool
    {
        return static::canAccess();
    }

    /**
     * @throws AuthorizationException se l'utente non e' super-admin
     */
    public function artisan(string $cmd): void
    {
        $this->authorizeSuperAdmin();

        if (! in_array($cmd, $this->getAllowedCommands(), true)) {
            return;
        }

        // Testo semplice: l'escape lo fa la vista.
        Artisan::call('queue:'.$cmd);
        $this->out = trim(Artisan::output(), "\n");
    }

    public function updatedFormData(string $value, string $key): void
    {
        if ($key === 'conn') {
            $this->saveEnv();
        }
    }

    /**
     * Scrive QUEUE_CONNECTION in .env. Richiamabile dal client Livewire (anche via form_data):
     * l'autorizzazione super-admin e la validazione del valore stanno qui, non nella vista.
     *
     * @throws AuthorizationException se l'utente non e' super-admin
     */
    public function saveEnv(): void
    {
        $this->authorizeSuperAdmin();

        $conn = $this->form_data['conn'] ?? null;
        if (! is_string($conn) || ! in_array($conn, $this->getAllowedConnections(), true)) {
            $this->form_data['conn'] = $this->old_value;

            return;
        }

        $envFile = $this->envFilePath();
        $newContent = Str::replace(
            'QUEUE_CONNECTION='.$this->old_value,
            'QUEUE_CONNECTION='.$conn,
            File::get($envFile),
        );
        Assert::string($newContent, '['.__LINE__.']['.class_basename($this).']');
        File::put($envFile, $newContent, true);
        putenv('QUEUE_CONNECTION='.$conn);
        $this->old_value = $conn;
    }

    /**
     * Connessioni queue accettate: le chiavi di config('queue.connections') fatte solo di [A-Za-z0-9_-]
     * (un valore con a capo o '=' non puo' aggiungere righe a .env).
     *
     * @return list<string>
     */
    public function getAllowedConnections(): array
    {
        $connections = config('queue.connections');
        Assert::isArray($connections);

        $allowed = [];
        foreach (array_keys($connections) as $name) {
            if (is_string($name) && preg_match('/^[A-Za-z0-9_-]+$/D', $name) === 1) {
                $allowed[] = $name;
            }
        }

        return $allowed;
    }

    /**
     * I metodi pubblici sono richiamabili dal client Livewire anche se la vista non mostra il pulsante.
     *
     * @throws AuthorizationException se l'utente non e' super-admin
     */
    protected function authorizeSuperAdmin(): void
    {
        if (! static::canAccess()) {
            throw new AuthorizationException;
        }
    }

    protected function envFilePath(): string
    {
        return base_path('.env');
    }

    /**
     * @throws AuthorizationException se l'utente non e' super-admin
     */
    public function dummyAction(): void
    {
        $this->authorizeSuperAdmin();

        for ($i = 0; $i < 1000; $i++) {
            /** @var DummyAction $action */
            $action = app(DummyAction::class)->onQueue();
            $action->execute();
        }

        session()->flash('message', '1000 dummy Action');
    }

    /**
     * Comandi queue:* esposti dal pannello (elenco chiuso, senza il prefisso).
     *
     * @return array<int, string>
     */
    public function getAllowedCommands(): array
    {
        return [
            'clear',
            'failed',
            'flush',
            'prune-batches',
            'prune-failed',
            'restart',
            // Senza «all» il comando vuole un ID e risponde «No retryable jobs found».
            'retry all',
        ];
    }

    /**
     * Pulsanti della vista: etichetta tradotta e richiesta di conferma, le stesse della pagina JobStatus.
     *
     * @return list<object{name: string, command: string, label: string, confirm: ?string, danger: bool}>
     */
    public function getActs(): array
    {
        $labels = [];
        foreach ((new JobStatus)->getActs() as $act) {
            $labels[$act->name] = $act;
        }

        $out = [];
        foreach ($this->getAllowedCommands() as $name) {
            $command = 'queue:'.$name;
            $act = $labels[$command] ?? null;
            $out[] = (object) [
                'name' => $name,
                'command' => $command,
                'label' => $act->label ?? $command,
                'confirm' => $act->confirm ?? null,
                'danger' => $act->danger ?? false,
            ];
        }

        return $out;
    }

    /**
     * @return array<string, int> chiave di traduzione => numero di righe
     */
    public function getCounters(): array
    {
        return [
            'jobs' => Job::query()->count(),
            'failed_jobs' => FailedJob::query()->count(),
            'batches' => JobBatch::query()->count(),
        ];
    }
}
