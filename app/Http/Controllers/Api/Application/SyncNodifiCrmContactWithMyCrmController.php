<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Actions\Crm\SyncIndividualFromNodifiCrmContact;
use App\Actions\Crm\SyncOrganisationFromNodifiCrmAccount;
use App\Http\Requests\Api\SyncNodifiCrmContactWithMyCrmRequest;
use App\Http\Responses\BadRequestResponse;
use App\Http\Responses\NoContentResponse;
use App\MyCRM\Data\Contacts\ContactCreatedData;
use App\MyCRM\Enums\ContactType;
use App\MyCRM\MyCrm;
use App\MyCRM\Responses\ResourceCreatedResponse;
use App\Salesforce\Actions\GetAccountFromSalesforceAction;
use App\Salesforce\Actions\GetContactFromSalesforceAction;
use App\Salesforce\Data\AccountData;
use App\Salesforce\Data\ContactData;
use App\Salesforce\Enums\SalesforceObject;
use App\User;
use Illuminate\Contracts\Support\Responsable;
use InvalidArgumentException;

class SyncNodifiCrmContactWithMyCrmController
{
    protected int $adviser;

    public function __construct(
        protected SyncNodifiCrmContactWithMyCrmRequest $request,
        protected MyCrm $mycrm,
        protected GetAccountFromSalesforceAction $getSalesforceAccount,
        protected GetContactFromSalesforceAction $getSalesforceContact,
        protected SyncIndividualFromNodifiCrmContact $syncIndividual,
        protected SyncOrganisationFromNodifiCrmAccount $syncOrganisation,
    ) {}

    /**
     * @throws \InvalidArgumentException If an unhandled SalesforceObject is encountered
     */
    public function __invoke(): Responsable
    {
        return match ($this->request->enum('type', SalesforceObject::class)) {
            SalesforceObject::Account => $this->syncEntityWithMyCrm(),
            SalesforceObject::Contact => $this->syncPersonWithMyCrm(),
            default => throw new InvalidArgumentException(vsprintf('Unhandled Salesforce contact type `%s`', [
                $this->request->input('type') ?: 'NULL',
            ]))
        };
    }

    private function syncEntityWithMyCrm(): Responsable
    {
        $account = $this->getSalesforceAccount->__invoke($this->request->input('id'));

        $this->adviser = $this->fetchMyCrmUserId($account->ownerId);

        return filled($account->mycrmId)
            ? $this->updateExistingEntity($account)
            : $this->createNewEntity($account);
    }

    private function createNewEntity(AccountData $account): Responsable
    {
        // Sync organisation to local database (handles MyCRM sync internally)
        $organisation = $this->syncOrganisation->__invoke($account);

        if (is_null($organisation?->mycrm_id)) {
            return new NoContentResponse();
        }

        return new ResourceCreatedResponse(new ContactCreatedData(
            id: $organisation->mycrm_id,
            type: ContactType::Entity
        ));
    }

    private function updateExistingEntity(AccountData $account): Responsable
    {
        // Sync organisation to local database (handles MyCRM sync internally)
        $this->syncOrganisation->__invoke($account);

        return new NoContentResponse();
    }

    private function syncPersonWithMyCrm(): Responsable
    {
        $contact = $this->getSalesforceContact->__invoke($this->request->input('id'));

        $this->adviser = $this->fetchMyCrmUserId($contact->ownerId);

        return filled($contact->mycrmId)
            ? $this->updateExistingPerson($contact)
            : $this->createNewPerson($contact);
    }

    private function createNewPerson(ContactData $contact): Responsable
    {
        // Sync individual to local database (creates Individual record for NodifiCRM groups)
        // This also handles marketing tag attachment and segmentation sync to MyCRM
        $individual = $this->syncIndividual->__invoke($contact);

        if (is_null($individual?->mycrm_id)) {
            return new NoContentResponse();
        }

        return new ResourceCreatedResponse(new ContactCreatedData(
            id: $individual->mycrm_id,
            type: ContactType::Person
        ));
    }

    private function fetchMyCrmUserId(?int $nodifiUserId): int
    {
        if (is_null($nodifiUserId)) {
            throw BadRequestResponse::inactiveOrMissingMyCrmReference();
        }

        if (is_null($id = User::active()->where('id', $nodifiUserId)->value('mycrm_id'))) {
            throw BadRequestResponse::inactiveOrMissingMyCrmReference();
        }

        return (int) $id;
    }

    private function updateExistingPerson(ContactData $contact): Responsable
    {
        throw_if(blank($contact->mycrmId), BadRequestResponse::inactiveOrMissingMyCrmReference());

        // Sync individual to local database (updates Individual record for NodifiCRM groups)
        // This also handles marketing tag attachment and segmentation sync to MyCRM
        $this->syncIndividual->__invoke($contact);

        return new NoContentResponse();
    }
}
