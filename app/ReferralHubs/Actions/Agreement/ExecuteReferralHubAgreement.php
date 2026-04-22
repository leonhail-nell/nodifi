<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions\Agreement;

use App\Crm\Actions\CreateCrmEntitiesForReferralHub;
use App\Exceptions\UserException;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementTerms;
use App\NodifiCRM\Jobs\SyncIntroducer as NodifiCRMSyncIntroducer;
use App\PositiveSalaryPackaging\Jobs\SyncIntroducer as PSPSyncIntroducer;
use App\ReferralHubs\Mail\NewReferralAgreementAcceptedMailable;
use App\User;
use Illuminate\Mail\Mailables\Address as MailAddress;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class ExecuteReferralHubAgreement
{
    public function __construct(
        private readonly GenerateReferralHubAgreementDocument $generateReferralHubAgreementDocument,
        private readonly CreateCrmEntitiesForReferralHub $createCrmEntitiesForReferralHub,
    ) {}

    public function __invoke(User $user, ReferralHub $referralHub): ReferralHubAgreement
    {
        Gate::forUser($user)
            ->authorize('execute', ReferralHub::class);

        throw_if(
            is_null($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        $referralHubAgreement = ReferralHubAgreement::forHubAndGroup($referralHub, $user->defaultGroup)
            ->latest()
            ->first();

        // Only a single active agreement can exist between a referral hub and a group at any one
        // time. We currently scope for all agreements, so we need to check if there are any
        // pending agreements before creating a new one.
        throw_if(
            $referralHubAgreement?->isActive(),
            RuntimeException::class,
            'An active referral hub agreement already exists between these two parties'
        );

        if (($firstTimeAgreement = is_null($referralHubAgreement)) || $referralHubAgreement->isTerminated()) {
            $terms = $referralHub->terms()->mostRecent()->first() ?: ReferralHubAgreementTerms::default()->first();

            throw_if(is_null($terms), 'Terms cannot be found for referral hub agreement.');

            /** @var ReferralHubAgreement $referralHubAgreement */
            $referralHubAgreement = $referralHub->agreements()->create([
                'group_id' => $user->defaultGroup->id,
                'referral_hub_agreement_terms_id' => $terms->id,
                'rendered_terms' => $terms->rendered(
                    broker: $referralHub,
                    referrer: $user->defaultGroup
                ),
                'created_by_id' => $user->id,
                'executed_by_id' => $user->id,
                'executed_at' => Date::now(),
            ]);

            $referralHub?->fees->map(fn ($fee) => $referralHubAgreement->fees()->create([
                'referral_hub_agreement_id' => $referralHubAgreement->id,
                'loan_type' => $fee->loan_type,
                'fee_type' => $fee->fee_type,
                'flat_fees' => $fee->flat_fees,
                'percentage_fees' => $fee->percentage_fees,
            ]));

            $this->generateHubAgreementDocument($referralHubAgreement);
            $this->sendHubAgreementAcceptedEmail($referralHubAgreement, $user, $firstTimeAgreement);
            $this->syncIntroducer($user, $referralHub);

            $this->createCrmEntitiesForReferralHub->__invoke(
                referrer: $user,
                referralHub: $referralHub,
            );

            return $referralHubAgreement;
        }

        $referralHubAgreement->update([
            'executed_by_id' => $user->id,
            'executed_at' => Date::now(),
        ]);

        if (is_null($referralHubAgreement->document_path)) {
            $this->generateHubAgreementDocument($referralHubAgreement);
        }

        $this->sendHubAgreementAcceptedEmail($referralHubAgreement, $user);
        $this->syncIntroducer($user, $referralHub);

        $this->createCrmEntitiesForReferralHub->__invoke(
            referrer: $user,
            referralHub: $referralHub,
        );

        return $referralHubAgreement;
    }

    private function generateHubAgreementDocument(ReferralHubAgreement $referralHubAgreement): void
    {
        $this->generateReferralHubAgreementDocument->__invoke($referralHubAgreement);
    }

    private function sendHubAgreementAcceptedEmail(ReferralHubAgreement $referralHubAgreement, User $user, bool $firstTimeAgreement = false): void
    {
        /** @var ReferralHub $referralHub */
        $referralHub = $referralHubAgreement->referralHub;
        $skipNotification = ($referralHub->automatically_create_default_agreement || $referralHub->only_enterprise_accessible) && ! $referralHub->enterprise_receives_notifications;

        if ($firstTimeAgreement && $skipNotification) {
            return;
        }

        Log::info('Sending new referral agreement accepted email', [
            'referral_hub' => $referralHub->id,
            'user' => $user->id,
            'executors' => $referralHub->group->referralAgreementExecutors()->pluck('email'),
        ]);

        $referralHub->group->referralAgreementExecutors()->each(
            fn (User $executor) => Mail::to(new MailAddress($executor->email, $executor->name))
                ->queue(new NewReferralAgreementAcceptedMailable($referralHub, $user->defaultGroup, $executor, $referralHubAgreement))
        );
    }

    private function syncIntroducer(User $executedBy, ReferralHub $referralHub): void
    {
        $owner = $referralHub->group->groupAppManagers()->filter->active->first();

        match (true) {
            $referralHub->usesPsp() => PSPSyncIntroducer::dispatch($executedBy),
            filled($owner) && $referralHub->usesNodifiCRM() => NodifiCRMSyncIntroducer::dispatch($executedBy, $owner),
            default => Log::info('Hub does not need to sync introducer accounts', [
                'referral_hub' => $referralHub->name,
            ]),
        };
    }
}
