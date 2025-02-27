<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Exceptions\UserException;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Exceptions\ReferralHubAgreementException;
use App\ReferralHubs\Mail\TerminateReferralHubAgreement as TerminateOwnedReferralHubAgreementMailable;
use App\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

final class TerminateOwnedReferralHubAgreement
{
    public function __invoke(User $user, ReferralHubAgreement $referralHubAgreement, bool $sendTerminateMailable = true): void
    {
        Gate::forUser($user)
            ->authorize('execute', ReferralHub::class);

        throw_if(
            is_null($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        throw_unless(
            $user->defaultGroup->referralHub?->id === $referralHubAgreement->referralHub->id,
            RuntimeException::class,
            'User does not have access to manage this referral hub'
        );

        throw_unless(
            $referralHubAgreement->isActive() || $referralHubAgreement->isPending(),
            ReferralHubAgreementException::noAgreementExists()
        );

        if ($sendTerminateMailable) {
            $recipients = $referralHubAgreement->group->referralAgreementExecutorEmailAddresses();

            throw_if(
                $recipients->isEmpty(),
                UserException::userGroupWithoutExecutors()
            );

            Mail::to($recipients)
                ->queue(new TerminateOwnedReferralHubAgreementMailable($referralHubAgreement->referralHub, $user->defaultGroup));
        }

        $referralHubAgreement->forceFill([
            'terminated_at' => now(),
            'terminated_by_id' => $user->id,
        ])->save();
    }
}
