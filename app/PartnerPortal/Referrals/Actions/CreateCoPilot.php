<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Actions;

use App\Actions\Applications\Templates\CreateBusinessApplication;
use App\Actions\Applications\Templates\CreateIndividualApplication;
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
        private CreateBusinessApplication $createCorporateEntityCoPilot,
        private CreateIndividualApplication $createSoleTraderCoPilot,
    ) {}

    public function __invoke(
        ApplicantType $applicantType,
        ProductType $productType,
        User $referrer,
        ?string $firstName = null,
        ?string $lastName = null,
        ?string $legalEntityName = null,
    ): Application {
        throw_unless(
            $productType->isForBusinessPurposes(),
            'Unsupported product type for CoPilot application.'
        );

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

        $groupId = (string) $lmgafReferralHub->group_id;
        $ownerId = $gam->id;

        if ($lmgafReferralHub->trigger_assister_submission) {
            $groupId = (string) $referrer->default_group_id;
            $ownerId = $referrer->id;
        }

        $application = match (true) {
            $applicantType->isPerson() && filled($firstName) && filled($lastName) => $this->createSoleTrader(
                $productType,
                $groupId,
                $ownerId,
                $firstName,
                $lastName
            ),
            $applicantType->isBusiness() && filled($legalEntityName) => $this->createCorporateEntity(
                $productType,
                $groupId,
                $ownerId,
                $legalEntityName
            ),
            default => throw new RuntimeException('Unsupported applicant name or type provided.'),
        };

        $application->forceFill([
            'referred_to_id' => $lmgafReferralHub->id,
            'referred_by_id' => $referrer->id,
        ])->save();

        return $application->refresh();
    }

    private function createSoleTrader(ProductType $productType, string $groupId, string $ownerId, string $firstName, string $lastName): Application
    {
        $application = $this->createSoleTraderCoPilot->__invoke($groupId, $ownerId, $productType);

        $application->primaryApplicant()?->update([
            'first_name' => $firstName,
            'last_name' => $lastName,
        ]);

        return $application;
    }

    private function createCorporateEntity(ProductType $productType, string $groupId, string $ownerId, string $legalEntityName): Application
    {
        $application = $this->createCorporateEntityCoPilot->__invoke($groupId, $ownerId, $productType);

        $application->primaryBusiness()?->update([
            'business_legal_name' => $legalEntityName,
        ]);

        return $application;
    }
}
