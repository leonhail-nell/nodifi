<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Actions;

use App\Crm\Organisations\Exceptions\UnacknowledgedDuplicateOrganisationException;
use App\Enums\TrustType;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\User;
use App\Values\AustralianPhoneNumber;

final readonly class CreateOrganisation
{
    public function __construct(
        private CheckForDuplicates $checkForDuplicates,
    ) {}

    public function __invoke(
        User $ownedByUser,
        Group $ownedByBrokerGroup,
        Kinds\Business $entityType,
        bool $duplicatesChecked = false,
        ?TrustType $trustType = null,
        ?string $abn = null,
        ?string $acn = null,
        ?string $legalName = null,
        ?string $businessName = null,
        ?string $externalId = null,
        ?string $phone = null,
    ): Organisation {
        $hasAllowableDuplicates = $this->checkForDuplicates
            ->__invoke(
                ownedByBrokerGroup: $ownedByBrokerGroup,
                abn: $abn,
                acn: $acn,
                legalName: $legalName,
                businessName: $businessName,
            )
            ->isNotEmpty();

        $hasStrictDuplicates = $this->checkForDuplicates
            ->__invoke(
                ownedByBrokerGroup: $ownedByBrokerGroup,
                abn: $abn,
                acn: $acn,
            )
            ->isNotEmpty();

        if ($hasStrictDuplicates || ($hasAllowableDuplicates && ! $duplicatesChecked)) {
            throw new UnacknowledgedDuplicateOrganisationException();
        }

        return Organisation::create([
            'owning_user_id' => $ownedByUser->id,
            'owning_broker_group_id' => $ownedByBrokerGroup->id,
            'kind_id' => $entityType,
            'trust_type' => $entityType->isTrust() ? $trustType : null,
            'abn' => $abn,
            'acn' => $acn,
            'legal_name' => $legalName,
            'business_name' => $businessName,
            'phone' => $phone ? AustralianPhoneNumber::make($phone) : null,
            'external_id' => $externalId,
        ]);
    }
}
