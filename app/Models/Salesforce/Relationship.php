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
    ];
}
