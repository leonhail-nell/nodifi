<?php

namespace App\JsonApi\V1\QuoteSettings;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseAdapter;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;
use Illuminate\Support\Facades\Auth;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'quote-settings';

    protected function creating($quoteSetting, ResourceObject $resource)
    {
        $this->attachOwner($quoteSetting);
    }

    private function attachOwner($quoteSetting)
    {
        $userInPayload = $quoteSetting->owner();
        $user = (config('app.env') == 'testing') ? Resources::getModel('users')::first() : Auth::user();

        if ($userInPayload->doesntExist() && $user) {
            $quoteSetting->owner()->associate($user)->save();
        }
    }

    // RELATIONSHIPS

    protected function owner()
    {
        return $this->belongsTo();
    }

    protected function quote()
    {
        return $this->hasOne();
    }
}
