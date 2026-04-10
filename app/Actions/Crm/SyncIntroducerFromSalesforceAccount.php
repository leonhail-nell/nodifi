<?php

declare(strict_types=1);

namespace App\Actions\Crm;

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Individuals\Actions\AddIntroducerToIndividual;
use App\Crm\Individuals\Exceptions\IntroducerException;
use App\Enums\Platform;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Salesforce\Actions\GetAccountFromSalesforceAction;
use App\Salesforce\Actions\GetIntroducerContactsForAccountAction;
use App\Salesforce\Data\AccountData;
use App\Salesforce\Data\ContactData;
use Illuminate\Support\Facades\Log;

final readonly class SyncIntroducerFromSalesforceAccount
{
    public function __construct(
        private GetAccountFromSalesforceAction $getAccount,
        private GetIntroducerContactsForAccountAction $getIntroducerContacts,
        private SyncOrganisationFromNodifiCrmAccount $syncOrganisation,
        private SyncIndividualFromNodifiCrmContact $syncIndividual,
        private AddIntroducerToIndividual $addIntroducerToIndividual,
    ) {}

    public function __invoke(string $accountId): void
    {
        $account = $this->getAccount->__invoke($accountId);

        if ($account->introducer === null) {
            Log::info('Account is not an introducer, skipping.', ['accountId' => $accountId]);

            return;
        }

        if (is_null($brokerGroup = Group::query()->nodifiCrm()->find($account->brokerGroupId))) {
            Log::warning('Broker group not found for SF Account.', [
                'accountId' => $accountId,
                'brokerGroupId' => $account->brokerGroupId,
            ]);

            return;
        }

        $organisation = $this->resolveOrganisation($account, $brokerGroup);

        if (is_null($organisation)) {
            return;
        }

        $this->ensureIntroducerGroup($organisation, $account, $brokerGroup);

        $contacts = $this->getIntroducerContacts->__invoke($accountId);

        $organisation->refresh();

        foreach ($contacts as $contact) {
            $individual = $this->resolveIndividual($contact, $brokerGroup);

            if (is_null($individual)) {
                continue;
            }

            if ($organisation->introducerGroup) {
                try {
                    $this->addIntroducerToIndividual->__invoke($individual, $organisation->introducerGroup);
                } catch (IntroducerException $e) {
                    throw_unless($e->duplicate, $e);
                    // Already an introducer for this group — idempotent, continue.
                }
            }
        }
    }

    private function resolveOrganisation(AccountData $account, Group $brokerGroup): ?Organisation
    {
        if ($account->nodifiId !== null) {
            $organisation = $brokerGroup->organisations()->firstWhere('external_id', $account->id);

            if ($organisation === null) {
                Log::warning('Pre-existing SF Account has NodifiID__c but no matching Organisation found — manual review required', [
                    'accountId' => $account->id,
                ]);

                return null;
            }

            if ($account->introducer !== null) {
                $organisation->update($account->introducer->toArray());
            }

            return $organisation->refresh();
        }

        return $this->syncOrganisation->__invoke($account);
    }

    private function resolveIndividual(ContactData $contact, Group $brokerGroup): ?Individual
    {
        if ($contact->nodifiId !== null) {
            $individual = $brokerGroup->individuals()->firstWhere('external_id', $contact->id);

            if ($individual === null) {
                Log::warning('Pre-existing SF Contact has NodifiID__c but no matching Individual found — manual review required', [
                    'contactId' => $contact->id,
                ]);

                return null;
            }

            if ($contact->introducer !== null) {
                $individual->update($contact->introducer->toArray());
            }

            return $individual->refresh();
        }

        return $this->syncIndividual->__invoke($contact);
    }

    private function ensureIntroducerGroup(Organisation $organisation, AccountData $account, Group $brokerGroup): void
    {
        $agreementType = $account->introducer?->agreementType;

        match ($agreementType) {
            IntroducerAgreementType::PrivatePaid,
            IntroducerAgreementType::PrivateUnpaid => $this->ensurePrivateIntroducerGroup($organisation, $account, $brokerGroup),
            IntroducerAgreementType::AFX => $this->resolveAfxGroup($organisation, $account),
            default => null, // None or null — no introducer group needed
        };
    }

    private function ensurePrivateIntroducerGroup(Organisation $organisation, AccountData $account, Group $brokerGroup): void
    {
        if ($organisation->introducer_group_id !== null) {
            return;
        }

        $introducerGroup = $brokerGroup->partners()->forceCreate([
            'platform' => Platform::IntroducerPortal,
            'name' => $account->name ?? $organisation->legal_name,
            'active' => true,
            'crm' => null,
        ]);

        $organisation->update(['introducer_group_id' => $introducerGroup->id]);
    }

    private function resolveAfxGroup(Organisation $organisation, AccountData $account): void
    {
        if ($account->nodifiId === null) {
            Log::warning('LMG Account missing NodifiID__c — cannot resolve AFX group', [
                'accountId' => $account->id,
            ]);

            return;
        }

        $afxGroup = Group::find($account->nodifiId);

        if ($afxGroup === null) {
            Log::warning('LMG Account NodifiID__c does not match a known Group — manual review required', [
                'accountId' => $account->id,
                'nodifiId' => $account->nodifiId,
            ]);

            return;
        }

        if ($organisation->introducer_group_id !== $afxGroup->id) {
            $organisation->update(['introducer_group_id' => $afxGroup->id]);
        }
    }
}
