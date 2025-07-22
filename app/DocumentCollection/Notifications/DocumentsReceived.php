<?php

declare(strict_types=1);

namespace App\DocumentCollection\Notifications;

use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\Group;
use App\Notifications\Concerns\NotificationThemes;
use App\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use InvalidArgumentException;

class DocumentsReceived extends Notification
{
    use NotificationThemes;

    private Application $application;

    private Group $group;

    private User $broker;

    public function __construct(
        private DocumentCollectionRequest $request,
    ) {
        $this->application = $this->request->application
            ?: throw new InvalidArgumentException('Document collection request must have an application.');

        $this->group = $this->application->group
            ?: throw new InvalidArgumentException('Document collection request must have a group.');

        $this->broker = $this->application->owner
            ?: throw new InvalidArgumentException('Document collection request must have an owner.');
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
            ->from(config('mail.from.nodifi.address'), 'Documents Received')
            ->subject("Documents Received | {$this->group->name}")
            ->markdown(
                'mail.document-collection.documents-received',
                $this->toArray()
            );
    }

    public function toArray(): array
    {
        return [
            ...$this->systemTheme($this->broker),
            'documentCollectionRequest' => $this->request->id,
            'name' => $this->broker->name ?? '',
            'sentTo' => $this->request->recipient?->display_name
                ?: $this->request->recipient_phone_or_email,
            'applicationName' => $this->application->display_name ?? '',
        ];
    }
}
