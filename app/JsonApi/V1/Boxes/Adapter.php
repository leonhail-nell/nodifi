<?php

namespace App\JsonApi\V1\Boxes;

use App\Box\Jobs\CreateFoldersForApplication;
use App\JsonApi\V1\FamAdapter;
use Illuminate\Support\Facades\Log;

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

        Log::info('Dispatching `CreateFoldersForApplication` job for `{application}` on create from `{class}`.', [
            'application' => $box->application?->guid ?: '',
            'class' => self::class,
        ]);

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

        Log::info('Dispatching `CreateFoldersForApplication` job for `{application}` on update from `{class}`.', [
            'application' => $box->application?->guid ?: '',
            'class' => self::class,
        ]);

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
