<?php

declare(strict_types=1);

namespace App\Models\Salesforce;

use Lester\EloquentSalesForce\Model;

class Lead extends Model
{
    public $table = 'Lead';

    public $columns = [
        'Id',
        'B2C_Flow_Name__c',
        'Current_Flow_Step__c',
        'Max_Flow_Step__c',
        'Updated_At__c',
    ];
}
