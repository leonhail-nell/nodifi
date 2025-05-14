<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions\Agreement;

use App\Exceptions\UserException;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\ReferralHubs\Mail\UpdatedReferralHubAgreement as SendUpdatedReferralHubAgreementMailable;
use App\User;
use Illuminate\Mail\Mailables\Address as MailAddress;
use Illuminate\Support\Facades\Mail;

class SendUpdatedReferralHubAgreement
{
    public function __invoke(Group $group, ReferralHub $referralHub, bool $forMlp = false): void
    {
        $recipients = $group->referralAgreementExecutors();

        throw_if(
            $recipients->isEmpty(),
            UserException::userGroupWithoutExecutors()
        );

        $recipients->each(
            fn (User $executor) => Mail::to(new MailAddress($executor->email, $executor->name))
                ->queue(new SendUpdatedReferralHubAgreementMailable($referralHub, $group, requestedBy: $executor, forMlp: $forMlp))
        );
    }
}
