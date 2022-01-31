<?php

namespace App\JsonApi\V1\AuxNowFinanceIncomes;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'aux-now-finance-incomes';

    // note: overwrite functions here if necessary
}
