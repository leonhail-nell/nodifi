<?php

declare(strict_types=1);

namespace App\ExternalApi\Crm\Fetchers;

use App\ExternalApi\Crm\Concerns\AuthorisesSalesforceEntities;
use App\ExternalApi\Crm\Contracts\CrmFetcher;
use App\ExternalApi\Crm\Exceptions\IndividualException;
use App\ExternalApi\Crm\Exceptions\OrganisationException;
use App\ExternalApi\Http\Resources\IndividualResource;
use App\ExternalApi\Http\Resources\OrganisationResource;
use App\Salesforce\Actions\GetAccountFromSalesforceAction;
use App\Salesforce\Actions\GetContactFromSalesforceAction;
use App\Salesforce\Exceptions\UnexpectedRecordsException;
use App\User;
use Saloon\Exceptions\Request\Statuses\NotFoundException;

class NodifiCRMFetcher implements CrmFetcher
{
    use AuthorisesSalesforceEntities;

    public function __construct(
        private GetContactFromSalesforceAction $getContact,
        private GetAccountFromSalesforceAction $getAccount,
    ) {}

    public function fetchIndividual(User $user, string $individualId): IndividualResource
    {
        try {
            $contact = $this->getContact->__invoke($individualId);
        } catch (UnexpectedRecordsException $e) {
            throw IndividualException::notFound($individualId, $e);
        }

        $this->authorise(
            user: $user,
            ownerId: $contact->ownerId,
            brokerGroupId: $contact->brokerGroupId,
            entityId: $individualId,
            exceptionClass: IndividualException::class,
        );

        return IndividualResource::fromSalesforceContact($contact);
    }

    public function fetchOrganisation(User $user, string $organisationId): OrganisationResource
    {
        try {
            $account = $this->getAccount->__invoke($organisationId);
        } catch (UnexpectedRecordsException|NotFoundException $e) {
            throw OrganisationException::notFound($organisationId, $e);
        }

        $this->authorise(
            user: $user,
            ownerId: $account->ownerId,
            brokerGroupId: $account->brokerGroupId,
            entityId: $organisationId,
            exceptionClass: OrganisationException::class,
        );

        return OrganisationResource::fromSalesforceAccount($account);
    }
}
