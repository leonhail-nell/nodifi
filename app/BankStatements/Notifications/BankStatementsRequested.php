<?php

declare(strict_types=1);

namespace App\BankStatements\Notifications;

use App\Models\Application\BankStatementRequest;
use App\Models\Application\Group;
use App\Notifications\Concerns\NotificationThemes;
use App\Notifications\Data\SmsMessage;
use App\Notifications\SmsChannel;
use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use InvalidArgumentException;

class BankStatementsRequested extends Notification implements ShouldQueue
{
    use NotificationThemes;
    use Queueable;

    private Group $group;

    private User $broker;

    public function __construct(
        private BankStatementRequest $bankStatementRequest,
    ) {
        $this->group = $this->bankStatementRequest->application?->group
            ?: throw new InvalidArgumentException('Bank statements request must have a group.');

        $this->broker = $this->bankStatementRequest->application->owner
            ?: throw new InvalidArgumentException('Bank statements request must have an owner.');
    }

    public function via(): array
    {
        return [
            $this->bankStatementRequest->via_sms
                ? SmsChannel::class
                : 'mail',
            'database',
        ];
    }

    public function toMail(): MailMessage
    {
        return (new MailMessage())
            ->from(config('mail.from.nodifi.address'), 'Bank Statement Request')
            ->subject("Bank Statements Request | {$this->group->name}")
            ->markdown(
                'mail.bank-statements.bank-statements-requested',
                $this->toArray(),
            );
    }

    public function toSms(): SmsMessage
    {
        return (new SmsMessage())
            ->from($this->bankStatementRequest->application?->sms_sender ?: '')
            ->view('sms.bank-statements.bank-statements-requested', [
                'url' => $this->bankStatementRequest->link,
            ]);
    }

    public function toArray(): array
    {
        return [
            ...$this->clientTheme($this->broker)->toArray(),
            'bankStatementRequest' => $this->bankStatementRequest->id,
            'name' => $this->bankStatementRequest->recipient->display_name ?? '',
            'url' => $this->bankStatementRequest->link,
            'brokerName' => $this->broker->name ?? '',
            'brokerEmail' => $this->broker->email ?? '',
            'brokerPhone' => AustralianPhoneNumber::format($this->broker->phone ?? ''),
        ];
    }
}
