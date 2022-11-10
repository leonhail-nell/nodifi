<?php

namespace App\JsonApi\V1\Commitments;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'commitments';

    // note: overwrite functions here if necessary

    public function update($record, $request)
    {
        $this->forbidden('Can not update the commitments record. See API docs for details.');
    }

    public function delete($record, $request)
    {
        $this->forbidden('Can not delete the commitments record. See API docs for details.');
    }
}
