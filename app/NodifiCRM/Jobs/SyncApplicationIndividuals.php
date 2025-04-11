<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\NodifiCRM\Data\Contact;
use App\NodifiCRM\Data\OpportunityContactRoleData;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;
use RuntimeException;

class SyncApplicationIndividuals extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    private Client $salesforceClient;

    public function __construct(public Application $application, public string $opportunityId) {}

    public function handle(Client $salesforce): void
    {
        $this->salesforceClient = $salesforce;

        throw_unless(filled($primaryApplicant = $this->application->primaryApplicant()), new RuntimeException('No Primary Applicant found'));
        $this->syncPerson($primaryApplicant, isPrimaryApplicant: true);

        if ($this->application->secondaryPerson()) {
            $this->syncPerson($this->application->secondaryPerson());
        }
    }

    /**
     * Sync Person to NodifiCRM
     */
    private function syncPerson(Person $person, bool $isPrimaryApplicant = false): void
    {
        Log::info('Syncing Individual Account from Application', [
            'data' => $accountData = [
                'RecordTypeId' => config('services.salesforce_nodificrm.record_types.account.individual'),
                'Name' => $person->name,
            ],
        ]);

        $response = $this->salesforceClient->sobjects('Account', ['method' => 'POST', 'body' => $accountData]);
        $individualAccountId = $this->throwOrGetResponseId($response, 'Failed to Create Individual Account');

        if ($isPrimaryApplicant) {
            $this->updatePrimaryAccountOnOpportunity($individualAccountId);
        }

        Log::info('Syncing Individual Contact from Application', [
            'data' => $contactData = Contact::fromPerson($person, $individualAccountId)->toArray(),
        ]);

        $response = $this->salesforceClient->sobjects('Contact', ['method' => 'POST', 'body' => $contactData]);
        $individualContactId = $this->throwOrGetResponseId($response, 'Failed to Create Individual Contact');

        $response = $this->salesforceClient->sobjects('OpportunityContactRole', [
            'method' => 'POST',
            'body' => (new OpportunityContactRoleData(
                contactId: $individualContactId,
                opportunityId: $this->opportunityId,
                isPrimary: $person->isApplicant()
            ))->toArray(),
        ]);
        $this->throwOrGetResponseId($response, 'Failed to Link Contact to an Opportunity');
    }

    private function throwOrGetResponseId(string|array $response, ?string $exceptionMessage): string
    {
        throw_unless(data_get($response, 'success'), new RuntimeException($exceptionMessage ?? 'Salesforce response did not return successfully'));

        return data_get($response, 'id');
    }

    private function updatePrimaryAccountOnOpportunity(string $accountId): void
    {
        $this->salesforceClient->sobjects("Opportunity/{$this->opportunityId}", [
            'method' => 'PATCH',
            'body' => [
                'AccountId' => $accountId,
            ],
        ]);
    }
}
