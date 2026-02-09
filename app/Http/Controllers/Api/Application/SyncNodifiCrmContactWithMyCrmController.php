<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Events\NodifiCrm\AccountCreated;
use App\Events\NodifiCrm\AccountUpdated;
use App\Events\NodifiCrm\ContactCreated;
use App\Events\NodifiCrm\ContactUpdated;
use App\Http\Requests\Api\SyncNodifiCrmContactWithMyCrmRequest;
use App\Http\Responses\BadRequestResponse;
use App\Http\Responses\NoContentResponse;
use App\MyCRM\Data\Contacts\Entities\CreateEntityData;
use App\MyCRM\Data\Contacts\Entities\UpdateEntityData;
use App\MyCRM\Data\Contacts\People\CreatePersonData;
use App\MyCRM\Data\Contacts\People\UpdatePersonData;
use App\MyCRM\MyCrm;
use App\MyCRM\Responses\ResourceCreatedResponse;
use App\Salesforce\Actions\GetAccountFromSalesforceAction;
use App\Salesforce\Actions\GetContactFromSalesforceAction;
use App\Salesforce\Data\AccountData;
use App\Salesforce\Data\ContactData;
use App\Salesforce\Enums\SalesforceObject;
use App\User;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Arr;
use InvalidArgumentException;

class SyncNodifiCrmContactWithMyCrmController
{
    protected int $adviser;

    public function __construct(
        protected SyncNodifiCrmContactWithMyCrmRequest $request,
        protected MyCrm $mycrm,
        protected GetAccountFromSalesforceAction $getSalesforceAccount,
        protected GetContactFromSalesforceAction $getSalesforceContact,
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

    private function syncPersonWithMyCrm(): Responsable
    {
        $contact = $this->getSalesforceContact->__invoke($this->request->input('id'));

        $this->adviser = $this->fetchMyCrmUserId($contact->ownerId);

        return filled($contact->mycrmId)
            ? $this->updateExistingPerson($contact)
            : $this->createNewPerson($contact);
    }

    private function createNewEntity(AccountData $account): ResourceCreatedResponse
    {
        $entity = $this->mycrm->onBehalfOfUser($this->adviser)->entities()->create(
            CreateEntityData::fromNodifiCrm($account)->withAdviserId($this->adviser)
        );

        AccountCreated::dispatch($account);

        return new ResourceCreatedResponse($entity);
    }

    private function createNewPerson(ContactData $contact): ResourceCreatedResponse
    {
        $person = $this->mycrm->onBehalfOfUser($this->adviser)->people()->create(
            CreatePersonData::fromNodifiCrm($contact)->withAdviserId($this->adviser)
        );

        $this->syncSegmentationData($person->id, $contact);

        ContactCreated::dispatch($contact);

        return new ResourceCreatedResponse($person);
    }

    private function fetchMyCrmUserId(?int $nodifiUserId): int
    {
        if (is_null($nodifiUserId)) {
            throw new BadRequestResponse('Unable to sync entity. No owner reference.');
        }

        if (is_null($id = User::active()->where('id', $nodifiUserId)->value('mycrm_id'))) {
            throw BadRequestResponse::inactiveOrMissingMyCrmReference();
        }

        return (int) $id;
    }

    private function syncSegmentationData(int $mycrmId, ContactData $contact): void
    {
        $this->mycrm->onBehalfOfUser($this->adviser)
            ->people()
            ->segmentation($mycrmId, Arr::pluck($contact->campaigns, 'name'));
    }

    private function updateExistingEntity(AccountData $account): Responsable
    {
        throw_if(blank($account->mycrmId), BadRequestResponse::inactiveOrMissingMyCrmReference());

        $this->mycrm->onBehalfOfUser($this->adviser)->entities()->update(
            $account->mycrmId,
            UpdateEntityData::fromNodifiCrm($account)
        );

        AccountUpdated::dispatch($account);

        return new NoContentResponse();
    }

    private function updateExistingPerson(ContactData $contact): Responsable
    {
        throw_if(blank($contact->mycrmId), BadRequestResponse::inactiveOrMissingMyCrmReference());

        $this->mycrm->onBehalfOfUser($this->adviser)->people()->update(
            $contact->mycrmId,
            UpdatePersonData::fromNodifiCrm($contact)
        );

        $this->syncSegmentationData($contact->mycrmId, $contact);

        ContactUpdated::dispatch($contact);

        return new NoContentResponse();
    }
}
