<?php

declare(strict_types=1);

namespace App\Models\Salesforce;

use Lester\EloquentSalesForce\Model;

class Account extends Model
{
    public $table = 'Account';

    public $columns = [
        'Id',
        'Full_Address__c',
        'Rel_Mobile_Phone__c',
    ];
}
