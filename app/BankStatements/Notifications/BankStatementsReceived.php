<?php

declare(strict_types=1);

namespace App\BankStatements\Notifications;

use App\Models\Application\BankStatementRequest;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Notifications\Concerns\NotificationThemes;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use InvalidArgumentException;

class BankStatementsReceived extends Notification implements ShouldQueue
{
    use NotificationThemes;
    use Queueable;

    private Group $group;

    private User $broker;

    private Person $recipient;

    public function __construct(
        private BankStatementRequest $bankStatementRequest,
    ) {
        $this->group = $this->bankStatementRequest->application?->group
            ?: throw new InvalidArgumentException('Bank statements request must have a group.');

        $this->broker = $this->bankStatementRequest->application->owner
            ?: throw new InvalidArgumentException('Bank statements request must have an owner.');

        $this->recipient = $this->bankStatementRequest->recipient
            ?: throw new InvalidArgumentException('Bank statements request must have a recipient.');
    }

    public function via(): array
    {
        return [
            'mail',
            'database',
        ];
    }

    public function toMail(): MailMessage
    {
        return (new MailMessage())
            ->from(config('mail.from.nodifi.address'), 'Bank Statement Request')
            ->subject("Bank Statements Received | {$this->group->crm_label}")
            ->markdown(
                'mail.bank-statements.bank-statements-received',
                $this->toArray()
            );
    }

    public function toArray(): array
    {
        return [
            ...$this->systemTheme($this->broker)->toArray(),
            'bankStatementRequest' => $this->bankStatementRequest->id,
            'name' => $this->broker->name ?? '',
            'sentTo' => $this->recipient->display_name ?? '',
            'applicationName' => $this->bankStatementRequest->application->display_name ?? '',
        ];
    }
}
