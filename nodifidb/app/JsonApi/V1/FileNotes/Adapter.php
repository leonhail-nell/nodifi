<?php

namespace App\JsonApi\V1\FileNotes;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'file-notes';

    // RELATIONSHIPS

    protected function application()
    {
        return $this->belongsTo();
    }
}
