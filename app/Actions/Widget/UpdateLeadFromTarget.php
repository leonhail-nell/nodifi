<?php

declare(strict_types=1);

namespace App\Actions\Widget;

use App\Actions\Applications\InviteApplicant;
use App\Enums\Widget\Target;
use App\Events\Lead\Created;
use App\Mail\SendMail;
use App\Models\Application\Lead;
use App\Nodifi\Services\LeadExpandService;
use Illuminate\Support\Facades\Mail;

class UpdateLeadFromTarget
{
    public function __construct(
        private InviteApplicant $inviteApplicantAction,
    ) {
    }

    public function __invoke(Lead $lead, Target $target): void
    {
        match ($target) {
            Target::Invite => $this->expandLead($lead)->inviteApplicant($lead)->sendNewLeadEmail($lead),
            Target::Draft => $this->expandLead($lead)->sendNewLeadEmail($lead),
            Target::SubmitInvite => $this->expandLead($lead)->submitToReferralHub($lead)->inviteApplicant($lead)->sendNewLeadEmail($lead),
            default => $this->submitToReferralHub($lead),
        };
    }

    private function inviteApplicant(Lead $lead): self
    {
        $this->inviteApplicantAction->__invoke($lead->application, $lead->person_1_email);

        return $this;
    }

    private function expandLead(Lead $lead): self
    {
        (new LeadExpandService(
            data: $lead->application,
            isQueryService: false,
        ))->expandTo($lead);

        return $this;
    }

    private function sendNewLeadEmail(Lead $lead): self
    {
        Mail::to($lead->application->owner->email)->send(new SendMail((object) [
            'subject' => "NodifiCX - You've got a New Lead!",
            'body' => [
                'brokerName' => $lead->application->owner->first_name,
            ],
            'template' => 'emails/templates/users/applicant/new-nodifi-cx-lead',
        ]));

        return $this;
    }

    private function submitToReferralHub(Lead $lead): self
    {
        Created::dispatch($lead);

        return $this;
    }
}
