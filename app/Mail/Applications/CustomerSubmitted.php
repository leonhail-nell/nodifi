<?php

declare(strict_types=1);

namespace App\Mail\Applications;

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;

class CustomerSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public string $brokerName;

    public string $applicantName;

    public string $applicationName;

    public string $applicationGuid;

    public function __construct(
        Application $application,
        User $broker,
        Person $submittingApplicant,
    ) {
        $this->brokerName = $broker->first_name ?: '';
        $this->applicantName = $submittingApplicant->display_name;
        $this->applicationName = $application->display_name ?: "Application #{$application->guid}";
        $this->applicationGuid = $application->guid;
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.applications.customer-application-submitted',
        );
    }
}
