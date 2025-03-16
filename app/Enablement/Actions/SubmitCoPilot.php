<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enablement\Rules\Ruleset;
use App\Enums\ReferralType;
use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\AppLoanType;
use App\Nodifi\Services\AssisterSubmitService;
use App\Nodifi\Services\InitDataService;
use App\NodifiCRM\Jobs\PushApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncReferredByApplication;
use App\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use RuntimeException;

final readonly class SubmitCoPilot
{
    public function __invoke(Application $application, User $referrer): Application
    {
        throw_unless(
            $application->referral_type === ReferralType::CoPilot,
            ValidationException::withMessages([
                'application' => 'Only Co-Pilot applications can be submitted.',
            ])
        );

        $this->checkApplicationMeetsMinimumRequirements($application);

        $this->updateReferralDetails($application, $referrer);

        if ($application->assisterSubmissions()->where('active', true)->exists()) {
            return $application->refresh();
        }

        if ($application->referredBy?->defaultGroup?->usesNodifiCrm()) {
            SyncReferredByApplication::dispatchSync($application);
        }

        match (true) {
            $application->referredTo?->trigger_assister_submission ?: false => $this->handleLevinPush($application),
            default => $this->handleNodifiCRMPush($application),
        };

        return $application->refresh();
    }

    private function checkApplicationMeetsMinimumRequirements(Application $application): void
    {
        Validator::make([
            'applicantType' => $application->applicant_type,
            'primaryApplicant' => $application->primaryApplicant(),
            'primaryBusinessLegalName' => $application->primaryBusiness()?->business_legal_name,
            'missingResidentialSituationOnOccupancy' => $application->occupancies->filter->isCurrent()->pluck('residential_situation')->contains(null),
            'missingIncomeOnBusinessOrApplicant' => $application->incomes->isEmpty(),
        ], Ruleset::coPilotApplication(), [
            'applicantType' => 'Primary Entity or Applicant',
            'primaryApplicant.first_name' => 'Applicant first name',
            'primaryApplicant.last_name' => 'Applicant last name',
            'primaryApplicant.email' => 'Applicant email',
            'primaryApplicant.mobile_phone' => 'Applicant mobile number',
            'primaryBusinessLegalName' => 'Primary business legal name',
            'missingResidentialSituationOnOccupancy' => 'Address and residential situation for all individuals',
            'missingIncomeOnBusinessOrApplicant' => 'Income for an applicant or business',
        ])->validate();
    }

    private function updateReferralDetails(Application $application, User $referrer): void
    {
        $application->update([
            'status' => ApplicationStatus::review(),
            'stage' => ApplicationStage::applicationReview(),
            'locked' => true,
        ]);

        if (filled($application->referred_by_id) && filled($application->referred_to_id)) {
            return;
        }

        $lmgafReferralHub = ReferralHub::supportsCoPilot()
            ->firstOrFail();

        $application->forceFill([
            'referred_by_id' => $referrer->id,
            'referred_to_id' => $lmgafReferralHub->id,
        ])->save();
    }

    private function handleLevinPush(Application $application): void
    {
        InitDataService::$routeName = 'init-data';
        (new InitDataService([
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => $application->guid,
                        'slug' => $this->slugFromCoPilotApplication($application),
                    ],
                ],
            ],
        ], false))->run();

        throw_unless(
            filled($flowSlug = $application->refresh()->flowStatuses->first()?->flow?->slug),
            new RuntimeException('Unable to determine flow slug.')
        );

        $application->getMostRecentFlowStatus()->update([
            'completed' => true,
        ]);
        AssisterSubmitService::$routeName = 'assister-submit';
        (new AssisterSubmitService([
            'data' => [
                'application' => $application->guid,
                'flow' => $flowSlug,
            ],
        ], false))->run();
    }

    private function handleNodifiCRMPush(Application $application): void
    {
        $hubGroup = $application->referredTo?->group;

        throw_unless(
            filled($hubGroup) && filled($ownerId = $hubGroup->groupAppManagers()->first()?->id),
            new RuntimeException('Referral Hub does not have a Group App Manager.')
        );

        $application->forceFill([
            'group_id' => $hubGroup->id,
            'owner_user_id' => $ownerId,
        ])->save();

        PushApplicationToNodifiCrm::dispatch($application->refresh());
    }

    private function slugFromCoPilotApplication(Application $application): string
    {
        $loanType = AppLoanType::tryFrom($application->appLoanType());

        return match (true) {
            $loanType?->isCommercialAsset() && $application->applicant_type?->isBusiness() => 'b2b-commercial-asset',
            $loanType?->isBusinessFunding() && $application->applicant_type?->isBusiness() => 'b2b-commercial-funding',
            $loanType?->isCommercialAsset() && $application->applicant_type?->isPerson() => 'b2b-commercial-individual-asset',
            $loanType?->isBusinessFunding() && $application->applicant_type?->isPerson() => 'b2b-commercial-individual-funding',
            default => throw ValidationException::withMessages([
                'application' => 'Only commercial B2B applications are supported for co-pilots submissions.',
            ]),
        };
    }
}
