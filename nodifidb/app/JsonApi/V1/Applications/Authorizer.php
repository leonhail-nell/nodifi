<?php

namespace App\JsonApi\V1\Applications;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'applications';

    public function readUsers($record, $request)
    {
        if (! $this->hasPermission('read', 'users')) {
            $this->forbidden();
        }
    }

    public function delete($record, $request)
    {
        parent::delete($record, $request);
        
        if ($record->commitments()->exists()) {
            $this->forbidden('Can not delete this Application because it has a commitment relation. See Commitment API docs for details.');
        }
    }
}
