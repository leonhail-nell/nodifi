<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions\Agreement;

use App\Exceptions\UserException;
use App\Models\Application\ReferralHub;
use App\ReferralHubs\Mail\SendReferralHubAgreement as SendReferralHubAgreementMailable;
use App\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendReferralHubAgreement
{
    public function __invoke(User $user, ReferralHub $referralHub): void
    {
        throw_if(
            is_null($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        $recipients = $user->defaultGroup->referralAgreementExecutorEmailAddresses();

        throw_if(
            $recipients->isEmpty(),
            UserException::userGroupWithoutExecutors()
        );

        Log::info(SendReferralHubAgreementMailable::class, [
            'referral_hub_id' => $referralHub->id,
            'requested_by' => $user->id,
            'recipients' => $recipients->toArray(),
        ]);

        Mail::to($recipients)
            ->queue(new SendReferralHubAgreementMailable($referralHub, $user->defaultGroup, requestedBy: $user));
    }
}
