<?php

declare(strict_types=1);

namespace Modules\Job\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Modules\Job\Models\Task;

class TaskCompleted extends Notification implements ShouldQueue
{
    use Queueable;

    /** Tentativi in coda (#1343): un errore passeggero del provider non perde il messaggio. */
    public int $tries = 3;

    /** Secondi per tentativo: sotto il `retry_after` (90) della connessione `database`. */
    public int $timeout = 60;

    /**
     * Attese fra i tentativi: riprovare subito ritrova il provider che ha appena respinto.
     *
     * @var array<int, int>
     */
    public array $backoff = [10, 60];

    /**
     * The task output.
     */
    private readonly string $output;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(string $output)
    {
        $this->output = $output;
    }

    /**
     * Get the notification's delivery channels.
     */
    /**
     * @return array<int, string>
     */
    public function via(Task $notifiable): array
    {
        $channels = [];
        if ($notifiable->notification_email_address) {
            $channels[] = 'mail';
        }

        if ($notifiable->notification_phone_number) {
            $channels[] = 'nexmo';
        }

        if ($notifiable->notification_slack_webhook !== '' && $notifiable->notification_slack_webhook !== '0') {
            $channels[] = 'slack';
        }

        return $channels;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(Task $task): MailMessage
    {
        return (new MailMessage)
            ->subject($task->description)
            ->greeting('Hi,')
            ->line(sprintf('%s just finished running.', $task->description))
            ->line($this->output);
    }

    /*
     * Get the Nexmo / SMS representation of the notification.
     *
     * public function toNexmo(Task $notifiable): NexmoMessage
     * {
     * return (new NexmoMessage())
     * ->content($notifiable->description.' just finished running.');
     * }
     */
    /*
     * Get the Slack representation of the notification.
     *
     * public function toSlack(Task $notifiable): SlackMessage
     * {
     * return (new SlackMessage())
     * ->content(config('app.name'))
     * ->attachment(function (SlackAttachment $attachment) use ($notifiable) {
     * $attachment
     * ->title('Totem Task')
     * ->content($notifiable->description.' just finished running.');
     * });
     * }
     */
}
