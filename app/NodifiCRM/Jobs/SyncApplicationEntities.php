<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Support\PartTree\PartTree;
use App\NodifiCRM\Data\Contact;
use App\NodifiCRM\Data\OpportunityContactRoleData;
use App\NodifiCRM\Data\Organisation;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use myoutdeskllc\SalesforcePhp\SalesforceApi;
use RuntimeException;

class SyncApplicationEntities extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    private SalesforceApi $salesforceClient;

    public function __construct(public Application $application, public string $opportunityId) {}

    public function handle(SalesforceApi $salesforce): void
    {
        $this->salesforceClient = $salesforce;

        $partTree = PartTree::make($this->application)
            ->primaryStructure();

        throw_unless(filled($partTree), new RuntimeException('No part tree structure for this application so unable to sync entities.'));

        $this->syncEntities($partTree);
    }

    private function syncEntities(Part $part, ?string $parentAccountId = null): void
    {
        match (true) {
            $part->isBusiness() => $this->syncBusiness($part, $parentAccountId),
            $part->isPeople() => $this->syncPerson($part, $parentAccountId),
            default => throw new RuntimeException('Unknown part type: '.$part->child_partable_type),
        };
    }

    /**
     * Sync Business Entity to NodifiCRM
     */
    private function syncBusiness(Part $part, ?string $parentAccountId = null): void
    {
        if (! $part->child instanceof Business) {
            return;
        }

        Log::info('Syncing Organisation Account from Application', [
            'data' => ($accountData = Organisation::fromBusiness($part->child))->toArray(),
        ]);

        $response = $this->salesforceClient->createRecord('Account', $accountData->toArray());
        $organisationAccountId = $this->throwOrGetResponseId($response, 'Failed to Create Organisation Account');

        if (is_null($parentAccountId)) {
            $this->updatePrimaryAccountOnOpportunity($organisationAccountId);
        }

        $response = $this->salesforceClient->createRecord('Account_Opportunity_Role__c', [
            'Opportunity__c' => $this->opportunityId,
            'Account__c' => $organisationAccountId,
            'Role__c' => $part->kind_type?->toNodifiCrmRole(),
            'Name' => $accountData->name,
        ]);
        $this->throwOrGetResponseId($response, 'Failed to Link to an Opportunity');

        if (filled($parentAccountId)) {
            $response = $this->salesforceClient->createRecord('Associated_Account_Role__c', [
                'Master_Account__c' => $parentAccountId,
                'Associated_Account__c' => $organisationAccountId,
                'Role__c' => $part->kind_type?->toNodifiCrmRole(),
            ]);
            $this->throwOrGetResponseId($response, 'Failed to Link to a Parent Account');
        }

        // Sync any children from Business parent
        $part->child->childParts->each(fn (Part $child) => $this->syncEntities($child, $organisationAccountId));
    }

    /**
     * Sync Person Entity to NodifiCRM
     */
    private function syncPerson(Part $part, ?string $parentAccountId = null): void
    {
        if (! $part->child instanceof Person) {
            return;
        }

        Log::info('Syncing Individual Account from Application', [
            'data' => $accountData = [
                'RecordTypeId' => config('services.salesforce.instances.nodificrm.record_types.account.individual'),
                'Name' => $part->child->name,
            ],
        ]);

        $response = $this->salesforceClient->createRecord('Account', $accountData);
        $individualAccountId = $this->throwOrGetResponseId($response, 'Failed to Create Individual Account');

        if (is_null($parentAccountId)) {
            $this->updatePrimaryAccountOnOpportunity($individualAccountId);
        }

        Log::info('Syncing Individual Contact from Application', [
            'data' => $contactData = Contact::fromPerson($part->child, $individualAccountId)->toArray(),
        ]);

        $response = $this->salesforceClient->createRecord('Contact', $contactData);
        $individualContactId = $this->throwOrGetResponseId($response, 'Failed to Create Individual Contact');

        $response = $this->salesforceClient->createRecord('OpportunityContactRole', (new OpportunityContactRoleData(
            contactId: $individualContactId,
            opportunityId: $this->opportunityId,
            isPrimary: $part->isApplicant()
        ))->toArray());
        $this->throwOrGetResponseId($response, 'Failed to Link Contact to an Opportunity');

        if (filled($parentAccountId)) {
            Log::info('Syncing Account Contact Relation', [
                'data' => [
                    'AccountId' => $parentAccountId,
                    'ContactId' => $individualContactId,
                    'IsActive' => true,
                    'Roles' => $part->kind_type?->toNodifiCrmRole(),
                ],
            ]);

            $response = $this->salesforceClient->createRecord('AccountContactRelation', [
                'AccountId' => $parentAccountId,
                'ContactId' => $individualContactId,
                'IsActive' => true,
                'Roles' => $part->kind_type?->toNodifiCrmRole(),
            ]);
            $this->throwOrGetResponseId($response, 'Failed to Link to a Parent Account');
        }
    }

    private function throwOrGetResponseId(?array $response, ?string $exceptionMessage): string
    {
        throw_unless($response && data_get($response, 'success'), new RuntimeException($exceptionMessage ?? 'Salesforce response did not return successfully'));

        return data_get($response, 'id');
    }

    private function updatePrimaryAccountOnOpportunity(string $accountId): void
    {
        $this->salesforceClient->updateRecord('Opportunity', $this->opportunityId, [
            'AccountId' => $accountId,
        ]);
    }
}
