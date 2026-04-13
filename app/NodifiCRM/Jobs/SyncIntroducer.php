<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\NodifiCRM\Data\IntroducerAccount;
use App\NodifiCRM\Data\IntroducerContact;
use App\Salesforce\Actions\CreateAccountAction;
use App\Salesforce\Actions\CreateContactAction;
use App\Salesforce\Actions\FindAccountAction;
use App\Salesforce\Actions\FindContactAction;
use App\Salesforce\Actions\FindUserByNodifiIdAction;
use App\Salesforce\Actions\GetRecordTypesAction;
use App\Salesforce\Actions\UpdateAccountAction;
use App\Salesforce\Actions\UpdateContactAction;
use App\Salesforce\Exceptions\UnexpectedRecordsException;
use App\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\Attributes\Queue;
use Illuminate\Support\Facades\Log;
use RuntimeException;

#[Queue('nodificrm')]
class SyncIntroducer extends NodifiCrmJob implements ShouldQueue
{
    public function __construct(public User $introducer, public User $owner) {}

    public function handle(
        FindUserByNodifiIdAction $findUser,
        GetRecordTypesAction $getRecordTypes,
        FindAccountAction $findAccount,
        FindContactAction $findContact,
        CreateAccountAction $createAccount,
        UpdateAccountAction $updateAccount,
        CreateContactAction $createContact,
        UpdateContactAction $updateContact,
    ): void {
        throw_unless($this->introducer->defaultGroup, new RuntimeException('No default group found for introducer'));

        // Find the Salesforce user for the owner
        try {
            $salesforceUser = $findUser->__invoke($this->owner->id);
        } catch (UnexpectedRecordsException $e) {
            throw new RuntimeException("No Salesforce User found for user {$this->owner->id}");
        }

        // Get record types for Account and Contact
        $recordTypes = $getRecordTypes->__invoke(['Account', 'Contact']);
        throw_unless($recordTypes->count(), new RuntimeException('No RecordTypes found.'));

        $accountRecordType = $recordTypes->where('sobjectType', 'Account')->where('name', 'Organisation')->first();
        throw_unless($accountRecordType, new RuntimeException('No RecordTypeId found for Account - Organisation'));

        $contactRecordTypeId = $recordTypes->where('sobjectType', 'Contact')->where('name', 'Contact')->pluck('id')->first();
        throw_unless($contactRecordTypeId, new RuntimeException('No RecordTypeId found for Contact - Contact'));

        // Find existing records
        $existingAccount = null;
        $existingContact = null;

        try {
            $existingAccount = $findAccount->__invoke((string) $this->introducer->default_group_id, $salesforceUser->id);
        } catch (UnexpectedRecordsException $e) {
            // Account doesn't exist, will be created
        }

        try {
            $existingContact = $findContact->__invoke((string) $this->introducer->id, $salesforceUser->id);
        } catch (UnexpectedRecordsException $e) {
            // Contact doesn't exist, will be created
        }

        // Prepare account data
        $accountData = IntroducerAccount::fromIntroducerGroupOwnerAndAccountRecord(
            introducerGroup: $this->introducer->defaultGroup,
            ownerId: $salesforceUser->id,
            recordId: $accountRecordType->id,
        )->toArray();

        Log::info('Syncing Introducer Account', $accountData);

        // Create or update account
        if ($existingAccount) {
            $account = $updateAccount->__invoke($existingAccount->id, $accountData);
        } else {
            $account = $createAccount->__invoke($accountData);
        }

        // Prepare contact data
        $contactData = IntroducerContact::fromIntroducerUserOwnerAccountAndRecord(
            introducer: $this->introducer,
            ownerId: $salesforceUser->id,
            recordId: $contactRecordTypeId,
            accountId: $account->id,
        )->toArray();

        Log::info('Syncing Introducer Contact', $contactData);

        // Create or update contact
        if ($existingContact) {
            $updateContact->__invoke($existingContact->id, $contactData);
        } else {
            $createContact->__invoke($contactData);
        }
    }
}
