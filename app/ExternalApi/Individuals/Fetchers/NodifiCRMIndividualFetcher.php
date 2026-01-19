<?php

declare(strict_types=1);

namespace App\ExternalApi\Individuals\Fetchers;

use App\ExternalApi\Http\Resources\IndividualResource;
use App\ExternalApi\Individuals\Contracts\IndividualFetcher;
use App\ExternalApi\Individuals\Exceptions\IndividualException;
use App\Nodifi\Enum\RoleName;
use App\Salesforce\Actions\GetContactFromSalesforceAction;
use App\Salesforce\Data\ContactData;
use App\Salesforce\Exceptions\UnexpectedRecordsException;
use App\User;

class NodifiCRMIndividualFetcher implements IndividualFetcher
{
    public function __construct(private GetContactFromSalesforceAction $getContact) {}

    /**
     * @throws \App\ExternalApi\Individuals\Exceptions\IndividualException
     */
    public function fetch(User $user, string $individualId): IndividualResource
    {
        try {
            $contact = $this->getContact->__invoke($individualId);
        } catch (UnexpectedRecordsException $e) {
            throw IndividualException::notFound($individualId, $e);
        }

        $this->authorise($user, $contact, $individualId);

        return IndividualResource::fromSalesforceContact($contact);
    }

    private function authorise(User $user, ContactData $contact, string $individualId): void
    {
        // Admin/TenantAppManager bypass
        if ($user->hasRole([RoleName::Admin, RoleName::TenantAppManager])) {
            return;
        }

        // Missing owner check
        if (blank($contact->ownerId) && blank($contact->brokerGroupId)) {
            throw IndividualException::missingOwner($individualId);
        }

        // Owner match (use loose equality to handle int/string ID comparison)
        if ($contact->ownerId == $user->id) {
            return;
        }

        // Group match (use loose equality to handle int/string ID comparison)
        if ($contact->brokerGroupId == $user->defaultGroup?->id) {
            return;
        }

        throw IndividualException::unauthorised($individualId);
    }
}
