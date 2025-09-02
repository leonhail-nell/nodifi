<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enablement\Rules\Ruleset;
use App\Enums\ReferralType;
use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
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

        throw_unless(
            $application->group_id === $referrer->default_group_id,
            ValidationException::withMessages([
                'application' => 'You must be associated to the same group as this application to submit as a co-pilot.',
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

        $this->handleNodifiCRMPush($application);

        return $application->refresh();
    }

    private function checkApplicationMeetsMinimumRequirements(Application $application): void
    {
        Validator::make([
            'applicantType' => $application->applicant_type,
            'primaryApplicant' => $application->primaryApplicant(),
            'primaryBusinessLegalName' => $application->primaryBusiness()?->business_legal_name,
            'personExists' => $application->peopleOnPartTree()->isNotEmpty(),
        ], Ruleset::coPilotApplication(), [
            'applicantType' => 'Primary Entity or Applicant',
            'primaryApplicant.first_name' => 'Applicant first name',
            'primaryApplicant.last_name' => 'Applicant last name',
            'primaryApplicant.email' => 'Applicant email',
            'primaryApplicant.mobile_phone' => 'Applicant mobile number',
            'primaryBusinessLegalName' => 'Primary business legal name',
            'personExists' => 'At least one person must exist on this application',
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
}
