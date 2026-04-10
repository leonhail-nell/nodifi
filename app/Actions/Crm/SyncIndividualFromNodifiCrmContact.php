<?php

declare(strict_types=1);

namespace App\Actions\Crm;

use App\Crm\Individuals\Actions\AttachMarketingTags;
use App\Crm\Individuals\Actions\CreateIndividual;
use App\Crm\Individuals\Actions\UpdateIndividual;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Salesforce\Data\ContactData;
use App\User;
use Illuminate\Support\Arr;

final readonly class SyncIndividualFromNodifiCrmContact
{
    public function __construct(
        private CreateIndividual $createIndividual,
        private UpdateIndividual $updateIndividual,
        private AttachMarketingTags $attachMarketingTags,
    ) {}

    public function __invoke(ContactData $contact): ?Individual
    {
        if (is_null($contact->brokerGroupId)) {
            return null;
        }

        if (is_null($brokerGroup = Group::query()->with('users:id,mycrm_id')->nodifiCrm()->find($contact->brokerGroupId))) {
            return null;
        }

        if (is_null($owner = $brokerGroup->users->find($contact->ownerId))) {
            return null;
        }

        $existing = $brokerGroup->individuals()->firstWhere('external_id', $contact->id);

        $individual = $existing
            ? $this->updateExisting($existing, $contact)
            : $this->createNew($owner, $brokerGroup, $contact);

        $this->attachMarketingTags->__invoke(
            individual: $individual,
            group: $brokerGroup,
            tagNames: Arr::pluck($contact->campaigns, 'name'),
            replace: true
        );

        return $individual->refresh();
    }

    private function updateExisting($existing, ContactData $contact): Individual
    {
        return $this->updateIndividual->__invoke(
            individual: $existing,
            firstName: $contact->firstName ?? $existing->first_name,
            lastName: $contact->lastName ?? $existing->last_name ?? '',
            middleName: $contact->middleName,
            phone: $contact->mobilePhone ?? $contact->phone,
            email: $contact->email,
            dateOfBirth: $contact->birthdate,
            isSoleTrader: $contact->isSoleTrader,
            marketingConsent: ! $contact->optedOutOfEmail,
            preferredName: $contact->preferredName,
            businessName: $contact->businessName,
            website: $contact->website,
            abnRegistrationDate: $contact->abnRegistrationDate,
            gstRegistrationDate: $contact->gstRegistrationDate,
            introducer: $contact->introducer,
            deferMyCrmSync: false,
        );
    }

    private function createNew(User $owner, $brokerGroup, ContactData $contact): Individual
    {
        return $this->createIndividual->__invoke(
            ownedByUser: $owner,
            ownedByBrokerGroup: $brokerGroup,
            firstName: $contact->firstName ?? '',
            lastName: $contact->lastName ?? '',
            middleName: $contact->middleName,
            phone: $contact->mobilePhone ?? $contact->phone,
            email: $contact->email,
            duplicatesChecked: true,
            externalId: $contact->id,
            dateOfBirth: $contact->birthdate,
            marketingConsent: ! $contact->optedOutOfEmail,
            isSoleTrader: $contact->isSoleTrader,
            preferredName: $contact->preferredName,
            businessName: $contact->businessName,
            website: $contact->website,
            abnRegistrationDate: $contact->abnRegistrationDate,
            gstRegistrationDate: $contact->gstRegistrationDate,
            introducer: $contact->introducer,
            deferMyCrmSync: false,
        );
    }
}
