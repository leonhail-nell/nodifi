<?php

namespace App\JsonApi\V1\FileNotes;

use App\Events\FileNote\Created;
use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'file-notes';

    protected function created($fileNote)
    {
        parent::created($fileNote);

        // * will only run if api is called from the FrontEnd. will not run if called by salesforce
        if (empty($fileNote->sf_created_date)) {

            $application = $fileNote->application;
            $assisterSub = $application->assisterSubmissions->where('active', 1)->first();

            event(new Created($fileNote, $application, $assisterSub));
        }
    }

    // RELATIONSHIPS

    protected function application()
    {
        return $this->belongsTo();
    }
}
