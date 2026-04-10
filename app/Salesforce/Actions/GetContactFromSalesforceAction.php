<?php

declare(strict_types=1);

namespace App\Salesforce\Actions;

use App\Salesforce\Data\ContactData;
use App\Salesforce\Enums\SalesforceObject;
use Illuminate\Support\Arr;

final class GetContactFromSalesforceAction extends SalesforceAction
{
    protected SalesforceObject $object = SalesforceObject::Contact;

    public function __invoke(string $id, array $fields = []): ContactData
    {
        $response = $this->executeQueryRaw(
            $this->buildQuery($id, $fields ?: $this->defaultFields())
        );

        $this->ensureOneRecordExists($response);

        return ContactData::fromArray($response['records'][0]);
    }

    protected function buildQuery(string $id, array $fields): string
    {
        $fields = Arr::except($fields, ['Id']);

        return vsprintf("SELECT Id, %s, (SELECT Campaign.Name from Contact.CampaignMembers) FROM Contact WHERE Id = '%s'", [
            implode(', ', $fields),
            $id,
        ]);
    }

    /**
     * @return string[]
     */
    protected function defaultFields(): array
    {
        return [
            'Owner.NodifiUserId__c',
            'Owner.BrokerGroupId__c',
            'OwnerBrokerGroup__c',
            'Account.ABN_Registered_Date__c',
            'Account.GST_Registered_Date__c',
            'MyCRMID__c',
            'Email',
            'MobilePhone',
            'Phone',
            'FirstName',
            'MiddleName',
            'LastName',
            'Birthdate',
            'Title',
            'HasOptedOutOfEmail',
            'SoleTrader__c',
            'TradingName__c',
            'PreferredName__c',
            'MailingStreet',
            'MailingCity',
            'MailingState',
            'MailingPostalCode',
            'MailingCountry',
            'ResidentialAddress__c',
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
