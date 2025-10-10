<?php

declare(strict_types=1);

namespace App\Notifications\Applications;

use App\Mail\Applications\CustomerSubmitted;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Notifications\Concerns\NotificationThemes;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use InvalidArgumentException;

final class CustomerApplicationSubmitted extends Notification implements ShouldQueue
{
    use NotificationThemes;
    use Queueable;

    private Group $group;

    private User $broker;

    public function __construct(
        private readonly Application $application,
        private readonly Person $submittingApplicant,
    ) {
        $this->group = $this->application->group
            ?: throw new InvalidArgumentException('Application must have a group.');

        $this->broker = $this->application->owner
            ?: throw new InvalidArgumentException('Application must have an owner.');
    }

    public function via(): array
    {
        return [
            'mail',
            'database',
        ];
    }

    public function toMail(): Mailable
    {
        $crmName = $this->group->crm?->toLabel() ?: 'Nodifi';

        return (new CustomerSubmitted($this->application, $this->broker, $this->submittingApplicant))
            ->to($this->broker->email)
            ->from(config('mail.from.nodifi.address'), $crmName)
            ->subject("Fact Find Submitted | {$crmName}")
            ->with($this->systemTheme($this->broker)->toArray());
    }

    public function toArray(): array
    {
        return [];
    }
}
