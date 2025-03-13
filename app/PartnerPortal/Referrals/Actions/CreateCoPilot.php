<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Actions;

use App\Actions\Applications\Templates\CreateCommercialCompanyApplication;
use App\Actions\Applications\Templates\CreateCommercialSoleTraderApplication;
use App\Enums\Applications\ProductType;
use App\Exceptions\UserException;
use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\ApplicantType;
use App\User;
use RuntimeException;

final readonly class CreateCoPilot
{
    public function __construct(
        private CreateCommercialCompanyApplication $createCorporateEntityCoPilot,
        private CreateCommercialSoleTraderApplication $createSoleTraderCoPilot,
    ) {}

    public function __invoke(ApplicantType $applicantType, ProductType $productType, User $referrer): Application
    {
        throw_unless(
            filled($referrer->defaultGroup),
            UserException::hasNoDefaultGroup($referrer)
        );

        $lmgafReferralHub = ReferralHub::supportsCoPilot()
            ->first();

        throw_unless(
            filled($lmgafReferralHub),
            new RuntimeException('At least one hub must support CoPilot applications.')
        );

        throw_unless(
            $gam = $lmgafReferralHub->group->groupAppManagers()->first(),
            new RuntimeException('Referral hub requires at least one group app manager.')
        );

        $group_id = $lmgafReferralHub->group_id;
        $owner_user_id = $gam->id;

        if ($lmgafReferralHub->trigger_assister_submission) {
            $group_id = $referrer->default_group_id;
            $owner_user_id = $referrer->id;
        }

        $application = match ($applicantType->value) {
            ApplicantType::person()->value => $this->createSoleTraderCoPilot->__invoke((string) $group_id, $owner_user_id, $productType),
            ApplicantType::business()->value => $this->createCorporateEntityCoPilot->__invoke((string) $group_id, $owner_user_id, productType: $productType),
            default => throw new RuntimeException('Unsupported applicant type.'),
        };

        $application->forceFill([
            'referred_to_id' => $lmgafReferralHub->id,
            'referred_by_id' => $referrer->id,
        ])->save();

        return $application->refresh();
    }
}
