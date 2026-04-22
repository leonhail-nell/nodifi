<?php

declare(strict_types=1);

namespace App\Actions\Crm;

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Individuals\Actions\AddIntroducerToIndividual;
use App\Crm\Individuals\Exceptions\IntroducerException;
use App\Data\Crm\SyncIntroducerStats;
use App\Enums\Platform;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Salesforce\Actions\GetAccountFromSalesforceAction;
use App\Salesforce\Actions\GetIntroducerContactsForAccountAction;
use App\Salesforce\Data\AccountData;
use App\Salesforce\Data\ContactData;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

final readonly class SyncIntroducerFromSalesforceAccount
{
    public function __construct(
        private GetAccountFromSalesforceAction $getAccount,
        private GetIntroducerContactsForAccountAction $getIntroducerContacts,
        private AddIntroducerToIndividual $addIntroducerToIndividual,
        private SyncIntroducerStats $stats,
    ) {}

    public function __invoke(string $groupId, bool $commit = false): SyncIntroducerStats
    {
        $brokerGroup = Group::query()->nodifiCrm()->find($groupId);

        if ($brokerGroup === null) {
            Log::warning('Introducer sync: broker group not found.', ['groupId' => $groupId]);

            return $this->stats;
        }

        Log::info('Introducer sync: starting.', ['groupId' => $groupId, 'commit' => $commit]);

        $organisations = $brokerGroup->organisations()
            ->whereNotNull('external_id')
            ->select(['id', 'external_id', 'updated_at', 'introducer_group_id', 'legal_name'])
            ->get()
            ->keyBy('external_id');

        $individuals = $brokerGroup->individuals()
            ->whereNotNull('external_id')
            ->select(['id', 'external_id', 'updated_at', 'first_name', 'last_name', 'email', 'phone'])
            ->get()
            ->keyBy('external_id');

        $this->getAccount->findAllByOwnerBrokerGroupId($groupId)
            ->each(function (AccountData $account) use ($brokerGroup, $organisations, $individuals, $commit) {
                $this->stats->accountsProcessed++;
                $this->processAccount($account, $brokerGroup, $organisations, $individuals, $commit);
            });

        Log::info('Introducer sync: complete.', [
            'groupId' => $groupId,
            'stats' => (array) $this->stats,
        ]);

        return $this->stats;
    }

    /**
     * @param  Collection<string, Organisation>  $organisations
     * @param  Collection<string, Individual>  $individuals
     */
    private function processAccount(
        AccountData $account,
        Group $brokerGroup,
        Collection $organisations,
        Collection $individuals,
        bool $commit,
    ): void {
        $organisation = $organisations->get($account->id);

        if ($organisation === null) {
            $this->stats->organisationsUnmatched++;
            Log::warning('Introducer sync: no matching organisation for Salesforce account.', [
                'accountId' => $account->id,
                'brokerGroupId' => $brokerGroup->id,
            ]);

            return;
        }

        $agreementType = $account->introducer?->agreementType;

        Log::debug('Introducer sync: processing account.', [
            'accountId' => $account->id,
            'organisationId' => $organisation->id,
            'agreementType' => $agreementType?->value,
        ]);

        $this->syncOrganisationMetadata($organisation, $account, $commit);

        $wouldHaveIntroducerGroup = $this->ensureIntroducerGroup($organisation, $account, $brokerGroup, $commit);

        Log::debug('Introducer sync: introducer group resolution.', [
            'organisationId' => $organisation->id,
            'wouldHaveIntroducerGroup' => $wouldHaveIntroducerGroup,
            'introducerGroupId' => $organisation->introducer_group_id,
            'agreementType' => $agreementType?->value,
        ]);

        $contacts = $this->getIntroducerContacts->__invoke($account->id);

        foreach ($contacts as $contact) {
            $this->stats->contactsProcessed++;
            $this->processContact($contact, $individuals, $organisation, $wouldHaveIntroducerGroup, $agreementType, $commit);
        }
    }

    private function syncOrganisationMetadata(Organisation $organisation, AccountData $account, bool $commit): void
    {
        if ($account->introducer === null) {
            return;
        }

        if ($this->localRecordIsNewer($organisation->updated_at, $account->lastModifiedDate)) {
            $this->stats->organisationsSkippedNewer++;

            return;
        }

        if ($commit) {
            $organisation->update($account->introducer->toArray());
        }

        $this->stats->organisationsUpdated++;
    }

    /**
     * @param  Collection<string, Individual>  $individuals
     */
    private function processContact(
        ContactData $contact,
        Collection $individuals,
        Organisation $organisation,
        bool $wouldHaveIntroducerGroup,
        ?IntroducerAgreementType $agreementType,
        bool $commit,
    ): void {
        if ($contact->introducer === null) {
            $this->stats->contactsSkippedNotIntroducer++;

            return;
        }

        $individual = $individuals->get($contact->id);

        if ($individual === null) {
            $this->stats->individualsUnmatched++;
            Log::warning('Introducer sync: no matching individual for Salesforce contact.', [
                'contactId' => $contact->id,
                'organisationId' => $organisation->id,
            ]);

            return;
        }

        Log::debug('Introducer sync: processing contact.', [
            'contactId' => $contact->id,
            'individualId' => $individual->id,
            'organisationId' => $organisation->id,
            'agreementType' => $agreementType?->value,
        ]);

        $this->syncIndividualMetadata($individual, $contact, $commit);

        if (! $wouldHaveIntroducerGroup) {
            return;
        }

        if ($agreementType === IntroducerAgreementType::AFX) {
            $this->stats->introducerUsersSkippedAfx++;
            Log::debug('Introducer sync: skipping user creation for AFX introducer.', [
                'individualId' => $individual->id,
                'organisationId' => $organisation->id,
            ]);

            return;
        }

        if ($commit && $organisation->introducerGroup) {
            try {
                $this->addIntroducerToIndividual->__invoke($individual, $organisation->introducerGroup);
            } catch (IntroducerException $e) {
                throw_unless($e->duplicate, $e);

                Log::debug('Introducer sync: individual already attached, skipping.', [
                    'individualId' => $individual->id,
                    'introducerGroupId' => $organisation->introducerGroup->id,
                ]);
            }
        }

        $this->stats->introducerUsersAttached++;
    }

    private function syncIndividualMetadata(Individual $individual, ContactData $contact, bool $commit): void
    {
        if ($contact->introducer === null) {
            return;
        }

        if ($this->localRecordIsNewer($individual->updated_at, $contact->lastModifiedDate)) {
            $this->stats->individualsSkippedNewer++;

            return;
        }

        if ($commit) {
            $individual->update($contact->introducer->toArray());
        }

        $this->stats->individualsUpdated++;
    }

    /**
     * True when the local Nodifi record has been updated more recently than the Salesforce
     * source - in which case we preserve the Nodifi data as the source of truth.
     */
    private function localRecordIsNewer(
        ?CarbonInterface $localUpdatedAt,
        ?CarbonInterface $salesforceLastModified,
    ): bool {
        if ($localUpdatedAt === null || $salesforceLastModified === null) {
            return false;
        }

        return $localUpdatedAt->greaterThan($salesforceLastModified);
    }

    /**
     * Ensures (or would ensure) that an introducer Group is associated with the Organisation.
     * Returns true when an introducer Group is (or would be) attached - used by callers to
     * decide whether to count introducer User attachments for each Contact.
     */
    private function ensureIntroducerGroup(
        Organisation $organisation,
        AccountData $account,
        Group $brokerGroup,
        bool $commit,
    ): bool {
        $agreementType = $account->introducer?->agreementType;

        return match ($agreementType) {
            IntroducerAgreementType::PrivatePaid,
            IntroducerAgreementType::PrivateUnpaid => $this->ensurePrivateIntroducerGroup($organisation, $account, $brokerGroup, $commit),
            IntroducerAgreementType::AFX => $this->resolveAfxGroup($organisation, $account, $commit),
            default => false, // None or null - no introducer group needed
        };
    }

    private function ensurePrivateIntroducerGroup(Organisation $organisation, AccountData $account, Group $brokerGroup, bool $commit): bool
    {
        if ($organisation->introducer_group_id !== null) {
            return true;
        }

        if (! $commit) {
            return true;
        }

        $introducerGroup = $brokerGroup->partners()->forceCreate([
            'platform' => Platform::IntroducerPortal,
            'name' => $account->name ?? $organisation->legal_name,
            'active' => true,
            'crm' => null,
        ]);

        $organisation->update([
            'introducer_group_id' => $introducerGroup->id,
        ]);

        return true;
    }

    private function resolveAfxGroup(Organisation $organisation, AccountData $account, bool $commit): bool
    {
        if ($account->nodifiId === null) {
            Log::warning('Introducer sync: LMG account missing NodifiID__c, cannot resolve AFX group.', [
                'accountId' => $account->id,
                'organisationId' => $organisation->id,
            ]);

            return false;
        }

        $afxGroup = Group::find($account->nodifiId);

        if ($afxGroup === null) {
            Log::warning('Introducer sync: LMG account NodifiID__c does not match a known group.', [
                'accountId' => $account->id,
                'nodifiId' => $account->nodifiId,
                'organisationId' => $organisation->id,
            ]);

            return false;
        }

        Log::debug('Introducer sync: resolved AFX group.', [
            'accountId' => $account->id,
            'afxGroupId' => $afxGroup->id,
            'afxGroupPlatform' => $afxGroup->platform?->value,
            'organisationId' => $organisation->id,
        ]);

        if ($commit && $organisation->introducer_group_id !== $afxGroup->id) {
            $organisation->update([
                'introducer_group_id' => $afxGroup->id,
            ]);
        }

        return true;
    }
}
