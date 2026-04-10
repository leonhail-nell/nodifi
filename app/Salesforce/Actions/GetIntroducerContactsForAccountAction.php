<?php

declare(strict_types=1);

namespace App\Salesforce\Actions;

use App\Salesforce\Data\ContactData;

final class GetIntroducerContactsForAccountAction extends SalesforceAction
{
    /**
     * @return ContactData[]
     */
    public function __invoke(string $accountId): array
    {
        $response = $this->executeQueryRaw($this->buildQuery($accountId));

        return array_map(
            fn (array $record) => ContactData::fromArray($record['Contact']),
            $response['records'] ?? []
        );
    }

    private function buildQuery(string $accountId): string
    {
        $contactFields = implode(', ', array_map(
            fn (string $field) => "Contact.{$field}",
            $this->contactFields()
        ));

        return vsprintf(
            "SELECT %s FROM AccountContactRelation WHERE AccountId = '%s' AND Contact.IsIntroducer__c = true",
            [$contactFields, $accountId]
        );
    }

    private function contactFields(): array
    {
        return [
            'Id',
            'NodifiID__c',
            'Owner.NodifiUserId__c',
            'Owner.BrokerGroupId__c',
            'OwnerBrokerGroup__c',
            'MyCRMID__c',
            'Email',
            'MobilePhone',
            'Phone',
            'FirstName',
            'MiddleName',
            'LastName',
            'Birthdate',
            'Title',
            'IsIntroducer__c',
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
