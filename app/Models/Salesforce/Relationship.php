<?php

namespace App\Models\Salesforce;

use Lester\EloquentSalesForce\Model;

class Relationship extends Model
{
    public $table = 'Relationship__c';

    public $columns = [
        'Id',
        'Partner__c',
        'Nodifi_Username__c',
        'Contact_Email__c',
        'Contact_Mobile1__c',
        'ACR_License_number__c',
    ];
}
