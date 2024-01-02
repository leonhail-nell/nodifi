<?php

declare(strict_types=1);

namespace App\Models\Ultimo;

use Lester\EloquentSalesForce\Model;

class Lead extends Model
{
    public $table = 'Lead';

    public $columns = [
        'Id',
        'FinanceForBusinessUse__c',
        'BrokerGroupId__c',
        'Email',
        'IndividualEmail__c',
        'IndividualFirstName__c',
        'IndividualLastName__c',
        'IndividualMobilePhone__c',
        'LeadType__c',
        'LoanAmount__c',
        'LoanPurpose__c',
        'LoanType__c',
        'NodifiApplicationExternalID__c',
        'NodifiIntroducer__c',
        'NodifiIntroducerGroup__c',
        'NodifiIntroducerName__c',
        'NodifiIntroducerEmail__c',
    ];
}
