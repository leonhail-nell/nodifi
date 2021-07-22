<?php

namespace App\JsonApi\V1\FileNotes;

use App\Events\FileNote\Created;
use App\JsonApi\V1\FamAdapter;
use App\Models\Application\FileNote;

class Adapter extends FamAdapter
{
    protected $resourceType = 'file-notes';

    protected function created(FileNote $fileNote)
    {
        // * will only run if api is called from the FrontEnd. will not run if called by salesforce
        if ( empty($fileNote->sf_created_date) ) {
            event(new Created($fileNote));
        }
    }

    // RELATIONSHIPS

    protected function application()
    {
        return $this->belongsTo();
    }
}
