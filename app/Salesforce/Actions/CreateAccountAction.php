<?php

declare(strict_types=1);

namespace App\Salesforce\Actions;

use App\Salesforce\Data\AccountData;
use App\Salesforce\Enums\SalesforceObject;

class CreateAccountAction extends SalesforceAction
{
    protected SalesforceObject $object = SalesforceObject::Account;

    public function __invoke(array $attributes): AccountData
    {
        $result = $this->salesforce->getStandardObjectApi()->createAccount($attributes);

        return AccountData::fromArray([
            'Id' => $result['id'],
            ...$attributes,
        ]);
    }
}
