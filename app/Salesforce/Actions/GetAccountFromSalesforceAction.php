<?php

declare(strict_types=1);

namespace App\Salesforce\Actions;

use App\Salesforce\Data\AccountData;
use App\Salesforce\Enums\SalesforceObject;
use Illuminate\Support\Collection;

class GetAccountFromSalesforceAction extends SalesforceAction
{
    protected SalesforceObject $object = SalesforceObject::Account;

    public function __invoke(string $id, array $fields = []): AccountData
    {
        return AccountData::fromArray(
            $this->getObject($id, $fields)
        );
    }

    public function findByNodifiId(string $nodifiId, array $fields = []): AccountData
    {
        $fields = array_unique($fields ?: $this->defaultFields());
        $fieldList = implode(', ', $fields);

        $response = $this->executeQueryRaw(
            vsprintf("SELECT Id, %s FROM Account WHERE NodifiID__c = '%s'", [$fieldList, $nodifiId])
        );

        $this->ensureOneRecordExists($response);

        return AccountData::fromArray($response['records'][0]);
    }

    /**
     * @return Collection<int, AccountData>
     */
    public function findAllByOwnerBrokerGroupId(string $brokerGroupId, array $fields = []): Collection
    {
        $fields = array_unique($fields ?: $this->defaultFields());
        $fieldList = implode(', ', $fields);

        $response = $this->executeQueryRaw(
            vsprintf("SELECT Id, %s FROM Account WHERE Owner.BrokerGroupId__c = '%s'", [$fieldList, $brokerGroupId])
        );

        return collect($response['records'] ?? [])->map(AccountData::fromArray(...));
    }

    /**
     * @return string[]
     */
    protected function defaultFields(): array
    {
        return [
            'LastModifiedDate',
            'Owner.NodifiUserId__c',
            'Owner.BrokerGroupId__c',
            'OwnerBrokerGroup__c',
            'MyCRM_ID__c',
            'Email__c',
            'EntityType__c',
            'Phone',
            'AccountName__c',
            'BusinessName__c',
            'ABN__c',
            'ACN__c',
            'IsIntroducer__c',
            'NodifiID__c',
            'AgreementType__c',
            'Referral_Categories__c',
            'Accounts_Email__c',
            'Secondary_Accounts_Email__c',
            'Bank_Account_Name__c',
            'BSB_Number__c',
            'Bank_Account_Number__c',
        ];
    }
}
