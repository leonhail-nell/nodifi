<?php

namespace App\JsonApi\V1\AuxPlentiPeople;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'aux-plenti-people';

    // note: overwrite functions here if necessary
    
    /**
     * note:
     * * overwrote the parent's function to be able to check record level
     */
    protected function hasRecordPermission($record, $action, $resource)
    {
        $this->application = $record->source;
        
        return parent::hasRecordPermission($record, $action, $resource);
    }
}
