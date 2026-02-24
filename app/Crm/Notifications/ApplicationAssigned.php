<?php

declare(strict_types=1);

namespace App\Crm\Notifications;

use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use App\Notifications\Concerns\NotificationThemes;
use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Uri;

class ApplicationAssigned extends Notification implements ShouldQueue
{
    use NotificationThemes;
    use Queueable;

    private const string APPLICATION_SUMMARY_PATH_TEMPLATE = 'applications/%s/summary';

    public function __construct(
        private readonly User $assignee,
        private readonly Application $application,
    ) {}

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
            ->from(config('mail.from.nodifi.address'), config('mail.from.nodifi.name'))
            ->subject("New Deal Assigned | {$this->assignee->defaultGroupOrFail()->crm_label}")
            ->markdown(
                'mail.applications.assigned-to',
                $this->toArray()
            );
    }

    public function toArray(): array
    {
        $primaryPerson = $this->application->getPrimaryPerson();

        return [
            ...$this->systemTheme($this->assignee)->toArray(),
            'name' => $this->application->display_name,
            'email' => $primaryPerson?->email ?: '',
            'phone' => $primaryPerson?->mobile_phone
                ? AustralianPhoneNumber::make($primaryPerson->mobile_phone)->formatted()
                : '',
            'loanAmount' => Money::make($this->application->loan?->actual_required_loan_amount)->toDollars(),
            'state' => $primaryPerson?->current_address?->state ?: '',
            'received' => $this->application->created_at ?: Date::now(),
            'assigned' => Date::now(),
            'url' => Uri::to(sprintf(self::APPLICATION_SUMMARY_PATH_TEMPLATE, $this->application->guid))
                ->withHost($this->assignee->platformDomain()->domain)
                ->value(),
        ];
    }
}
