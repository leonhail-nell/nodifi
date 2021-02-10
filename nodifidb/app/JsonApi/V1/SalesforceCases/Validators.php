<?php

namespace App\JsonApi\V1\SalesforceCases;

use App\JsonApi\V1\BaseValidators;
use Illuminate\Validation\Rule;

class Validators extends BaseValidators
{
    protected $resourceType = 'salesforce-cases';
}
