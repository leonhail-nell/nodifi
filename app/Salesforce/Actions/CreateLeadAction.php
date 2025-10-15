<?php

declare(strict_types=1);

namespace App\Salesforce\Actions;

use App\Salesforce\Data\LeadData;
use App\Salesforce\Enums\SalesforceObject;

class CreateLeadAction extends SalesforceAction
{
    protected SalesforceObject $object = SalesforceObject::Lead;

    public function __invoke(array $attributes): LeadData
    {
        $result = $this->salesforce->getStandardObjectApi()->createLead($attributes);

        return LeadData::fromArray([
            'Id' => $result['id'],
            ...$attributes,
        ]);
    }
}
