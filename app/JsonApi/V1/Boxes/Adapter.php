<?php

namespace App\JsonApi\V1\Boxes;

use App\Box\Jobs\CreateFoldersForApplication;
use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'boxes';

    /**
     * @param  \App\Models\Application\Box  $box
     */
    protected function created($box)
    {
        parent::created($box);

        if (! config('boxapi.enabled')) {
            return;
        }

        CreateFoldersForApplication::dispatch($box->application);
    }

    /**
     * @param  \App\Models\Application\Box  $box
     */
    protected function updated($box)
    {
        parent::updated($box);

        if (! config('boxapi.enabled')) {
            return;
        }

        CreateFoldersForApplication::dispatch($box->application);
    }

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }

    protected function validations()
    {
        return $this->hasMany();
    }
}
