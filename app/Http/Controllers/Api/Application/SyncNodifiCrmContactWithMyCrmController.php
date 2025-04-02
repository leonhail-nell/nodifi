<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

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
    ) {
        $this->adviser = (int) User::where('id', $this->request->integer('userId'))->value('mycrm_id');

        $this->mycrm->onBehalfOfUser($this->adviser);
    }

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

        return filled($account->mycrmId)
            ? $this->updateExistingEntity($account)
            : $this->createNewEntity($account);
    }

    private function syncPersonWithMyCrm(): Responsable
    {
        $contact = $this->getSalesforceContact->__invoke($this->request->input('id'));

        return filled($contact->mycrmId)
            ? $this->updateExistingPerson($contact)
            : $this->createNewPerson($contact);
    }

    private function createNewEntity(AccountData $account): ResourceCreatedResponse
    {
        return new ResourceCreatedResponse($this->mycrm->entities()->create(
            CreateEntityData::fromNodifiCrm($account)->withAdviserId($this->adviser)
        ));
    }

    private function createNewPerson(ContactData $contact): ResourceCreatedResponse
    {
        $person = $this->mycrm->people()->create(
            CreatePersonData::fromNodifiCrm($contact)->withAdviserId($this->adviser)
        );

        $this->syncSegmentationData($person->id, $contact);

        return new ResourceCreatedResponse($person);
    }

    private function syncSegmentationData(int $mycrmId, ContactData $data): void
    {
        $this->mycrm->people()->segmentation($mycrmId, Arr::pluck($data->campaigns, 'name'));
    }

    private function updateExistingEntity(AccountData $account): Responsable
    {
        if (is_null($account->mycrmId)) {
            return new BadRequestResponse("Unable to update entity `{$account->id}`. No MyCRM reference.");
        }

        $this->mycrm->entities()->update(
            $account->mycrmId,
            UpdateEntityData::fromNodifiCrm($account)
        );

        return new NoContentResponse();
    }

    private function updateExistingPerson(ContactData $contact): Responsable
    {
        if (is_null($contact->mycrmId)) {
            return new BadRequestResponse("Unable to update person `{$contact->id}`. No MyCRM reference.");
        }

        $this->mycrm->people()->update(
            $contact->mycrmId,
            UpdatePersonData::fromNodifiCrm($contact)
        );

        $this->syncSegmentationData($contact->mycrmId, $contact);

        return new NoContentResponse();
    }
}
