<?php

namespace App\JsonApi\V1\AuxNowFinanceExpenses;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'aux-now-finance-expenses';

    // note: overwrite functions here if necessary
}
