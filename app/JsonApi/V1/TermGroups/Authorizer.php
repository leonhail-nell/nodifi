<?php

namespace App\JsonApi\V1\TermGroups;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'term-groups';

    public function update($record, $request): void
    {
        if ($record->source === 'seed') {
            $this->forbidden('Can not update seeded record. See API docs for details.');
        }
    }

    public function delete($record, $request): void
    {
        if ($record->source === 'seed') {
            $this->forbidden('Can not delete seeded record. See API docs for details.');
        }
    }
}
