<?php

namespace App\JsonApi\V1\QuoteSettings;

use App\JsonApi\V1\BaseAdapter;
use App\User;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'quote-settings';

    protected function creating($quoteSetting, ResourceObject $resource)
    {
        $this->attachOwner($quoteSetting);
    }

    protected function filter($query, Collection $filters): void
    {
        parent::filter($query, $filters);

        /** @var \Illuminate\Database\Eloquent\Builder|\App\Models\Application\QuoteSetting $query */
        $query->standalone();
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

    private function attachOwner($quoteSetting)
    {
        $userInPayload = $quoteSetting->owner();
        $user = (config('app.env') == 'testing') ? User::first() : Auth::user();

        if ($userInPayload->doesntExist() && $user) {
            $quoteSetting->owner()->associate($user)->save();
        }
    }
}
