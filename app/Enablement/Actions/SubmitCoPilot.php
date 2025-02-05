<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enums\ReferralType;
use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\AppLoanType;
use App\Nodifi\Services\AssisterSubmitService;
use App\Nodifi\Services\InitDataService;
use App\User;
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

        $this->updateReferralDetails($application, $referrer);

        if ($application->assisterSubmissions()->where('active', true)->exists()) {
            $application->update([
                'status' => ApplicationStatus::review(),
                'stage' => ApplicationStage::applicationReview(),
                'locked' => true,
            ]);

            return $application->refresh();
        }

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

        AssisterSubmitService::$routeName = 'assister-submit';
        (new AssisterSubmitService([
            'data' => [
                'application' => $application->guid,
                'flow' => $flowSlug,
            ],
        ], false))->run();

        return $application->refresh();
    }

    private function updateReferralDetails(Application $application, User $referrer): void
    {
        if (filled($application->referred_by_id) && filled($application->referred_to_id)) {
            return;
        }

        $lmgafReferralHub = ReferralHub::triggerAssisterSubmission()
            ->supportsCoPilot()
            ->firstOrFail();

        $application->forceFill([
            'referred_by_id' => $referrer->id,
            'referred_to_id' => $lmgafReferralHub->id,
        ])->save();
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
