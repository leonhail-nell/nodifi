<?php

namespace App\JsonApi\V1\FileNotes;

use App\JsonApi\V1\FamAuthorizer;

class Authorizer extends FamAuthorizer
{
    protected $resourceType = 'file-notes';

    // note: overwrite functions here if necessary
}
