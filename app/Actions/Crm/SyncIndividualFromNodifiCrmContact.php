<?php

declare(strict_types=1);

namespace App\Actions\Crm;

use App\Crm\Individuals\Actions\AttachMarketingTags;
use App\Crm\Individuals\Actions\CreateIndividual;
use App\Crm\Individuals\Actions\UpdateIndividual;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Salesforce\Data\ContactData;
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
        // Skip sync if no broker group ID provided
        if (is_null($contact->brokerGroupId)) {
            return null;
        }

        // Look up Individual by owning_broker_group_id + external_id
        $brokerGroup = Group::query()->nodifiCrm()->find($contact->brokerGroupId);

        // Skip if broker group doesn't exist
        if (is_null($brokerGroup)) {
            return null;
        }

        $existing = $brokerGroup->individuals()->firstWhere('external_id', $contact->id);

        if ($existing) {
            // Update existing Individual
            $individual = $this->updateIndividual->__invoke(
                individual: $existing,
                firstName: $contact->firstName ?? $existing->first_name,
                lastName: $contact->lastName ?? $existing->last_name ?? '',
                middleName: $contact->middleName,
                phone: $contact->mobilePhone ?? $contact->phone,
                email: $contact->email,
                dateOfBirth: $contact->birthdate,
                isSoleTrader: $existing->is_sole_trader,
            );
        } else {
            // Create new Individual
            $individual = $this->createIndividual->__invoke(
                ownedByBrokerGroup: $brokerGroup,
                firstName: $contact->firstName ?? '',
                lastName: $contact->lastName ?? '',
                middleName: $contact->middleName,
                phone: $contact->mobilePhone ?? $contact->phone,
                email: $contact->email,
                duplicatesChecked: true, // NodifiCRM is the source of truth
                externalId: $contact->id,
                dateOfBirth: $contact->birthdate,
            );
        }

        // Sync marketing tags from campaigns (replace strategy)
        $this->attachMarketingTags->__invoke(
            individual: $individual,
            group: $brokerGroup,
            tagNames: Arr::pluck($contact->campaigns, 'name'),
            replace: true
        );

        // Sync marketing consent (inverted from optedOutOfEmail)
        $individual->update([
            'marketing_consent' => ! $contact->optedOutOfEmail,
        ]);

        return $individual->refresh();
    }
}
