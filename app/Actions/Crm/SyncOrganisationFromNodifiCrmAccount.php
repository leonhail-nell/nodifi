<?php

declare(strict_types=1);

namespace App\Actions\Crm;

use App\Crm\Organisations\Actions\CreateOrganisation;
use App\Crm\Organisations\Actions\UpdateOrganisation;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Kinds\Business;
use App\Salesforce\Data\AccountData;
use App\User;

final readonly class SyncOrganisationFromNodifiCrmAccount
{
    public function __construct(
        private CreateOrganisation $createOrganisation,
        private UpdateOrganisation $updateOrganisation,
    ) {}

    public function __invoke(AccountData $account): ?Organisation
    {
        if (is_null($account->brokerGroupId)) {
            return null;
        }

        if (is_null($brokerGroup = Group::query()->nodifiCrm()->find($account->brokerGroupId))) {
            return null;
        }

        if (is_null($owner = $brokerGroup->users->find($account->ownerId))) {
            return null;
        }

        /** @var \App\Nodifi\Enum\Kinds\Business */
        $entityType = Kinds\Business::tryFromNull($account->entityType, Kinds\Business::company());

        $existing = $brokerGroup->organisations()->firstWhere('external_id', $account->id);

        $organisation = $existing
            ? $this->updateExisting($existing, $entityType, $account)
            : $this->createNew($owner, $brokerGroup, $entityType, $account);

        return $organisation->refresh();
    }

    private function updateExisting(Organisation $existing, Business $entityType, AccountData $account): Organisation
    {
        return $this->updateOrganisation->__invoke(
            organisation: $existing,
            entityType: $entityType,
            abn: $account->abn,
            acn: $account->acn,
            legalName: $account->name ?? $existing->legal_name,
            businessName: $account->companyName,
            phone: $account->phone,
            trustType: $existing->trust_type,
            introducer: $account->introducer,
            deferMyCrmSync: false,
        );
    }

    private function createNew(User $owner, Group $brokerGroup, Business $entityType, AccountData $account): Organisation
    {
        return $this->createOrganisation->__invoke(
            ownedByUser: $owner,
            ownedByBrokerGroup: $brokerGroup,
            entityType: $entityType,
            duplicatesChecked: true, // NodifiCRM is the source of truth
            trustType: null,
            abn: $account->abn,
            acn: $account->acn,
            legalName: $account->name ?? '',
            businessName: $account->companyName,
            externalId: $account->id,
            phone: $account->phone,
            introducer: $account->introducer,
            deferMyCrmSync: false,
        );
    }
}
