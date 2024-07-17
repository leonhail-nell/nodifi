<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions\Agreement;

use App\Exceptions\UserException;
use App\Models\Application\ReferralHub;
use App\ReferralHubs\Mail\SendReferralHubAgreement as SendReferralHubAgreementMailable;
use App\User;
use Illuminate\Support\Facades\Mail;

class SendReferralHubAgreement
{
    public function __invoke(User $user, ReferralHub $referralHub): void
    {
        throw_if(
            is_null($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        foreach ($user->defaultGroup->principalEmailAddresses() as $recipient) {
            Mail::to($recipient)
                ->queue(new SendReferralHubAgreementMailable($referralHub, $user));
        }
    }
}
