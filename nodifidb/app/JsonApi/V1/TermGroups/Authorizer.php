<?php

namespace App\JsonApi\V1\TermGroups;

use App\JsonApi\V1\BaseAuthorizer;
use Log;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'term-groups';

    public function update($record, $request)
    {
        // Log::debug('record !!!', [$record]);
        // Log::debug('record source', [$record->source]);
        if ($record->source === 'seed') {
            $this->forbidden('Can not update seeded record. See API docs for details.');
        }
    }

    public function delete($record, $request)
    {
        if ($record->source === 'seed') {
            $this->forbidden('Can not delete seeded record. See API docs for details.');
        }
    }
}
