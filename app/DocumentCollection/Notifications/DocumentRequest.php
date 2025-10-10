<?php

declare(strict_types=1);

namespace App\DocumentCollection\Notifications;

use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\Group;
use App\Models\Application\Person;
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

final class DocumentRequest extends Notification implements ShouldQueue
{
    use NotificationThemes;
    use Queueable;

    private Group $group;

    private User $broker;

    private ?Person $recipient;

    public function __construct(
        private readonly DocumentCollectionRequest $documentCollectionRequest,
    ) {
        $this->group = $this->documentCollectionRequest->application->group
            ?: throw new InvalidArgumentException('Document collection request must have a group.');

        $this->broker = $this->documentCollectionRequest->application->owner
            ?: throw new InvalidArgumentException('Document collection request must have an owner.');

        $this->recipient = $this->documentCollectionRequest->recipient;
    }

    public function via(): array
    {
        return [
            $this->documentCollectionRequest->via_phone
                ? SmsChannel::class
                : 'mail',
            'database',
        ];
    }

    public function toMail(): MailMessage
    {
        return (new MailMessage())
            ->from(config('mail.from.nodifi.address'), 'Document Request')
            ->subject("Secure Document Upload | {$this->group->name}")
            ->markdown(
                'mail.document-collection.document-request',
                $this->toArray()
            );
    }

    public function toSms(): SmsMessage
    {
        return (new SmsMessage())
            ->from($this->documentCollectionRequest->application->sms_sender ?: '')
            ->view('sms.document-collection.document-request', [
                'firstName' => $this->recipient?->first_name,
                'url' => $this->documentCollectionRequest->public_link,
                'brokerName' => $this->broker->name ?? '',
                'brokerPhone' => $this->broker->phone ? AustralianPhoneNumber::format($this->broker->phone) : '',
            ]);
    }

    public function toArray(): array
    {
        return [
            ...$this->clientTheme($this->broker)->toArray(),
            'name' => $this->recipient?->display_name,
            'url' => $this->documentCollectionRequest->public_link,
            'brokerName' => $this->broker->name,
            'brokerEmail' => $this->broker->email,
            'brokerPhone' => $this->broker->phone ? AustralianPhoneNumber::format($this->broker->phone) : null,
        ];
    }
}
