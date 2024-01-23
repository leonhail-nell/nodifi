<?php

declare(strict_types=1);

namespace App\Models\Ultimo;

use Lester\EloquentSalesForce\Model;

class Opportunity extends Model
{
    public $table = 'Opportunity';

    public $columns = [
        'Id',
        'NodifiApplicationExternalID__c',
        'Lender__c',
        'Amount',
        'NetAmountFinanced__c',
        'StageName',
        'SubStage__c',
    ];
}
