<?php

namespace App\Http\Helpers\JsonApi\Filters;

use App\Http\Helpers\JsonApi\Filter;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class AuthFilter extends Filter {

    private $user;

    public function run() {

        $this->user = Auth::user();

        if ( $this->canReadAll() || !method_exists($this->resourceClass, 'allAccessible') ) return $this->query;

        $records = $this->getRecords();

        return $this->query->whereIn('id', $records);
    }

    private function canReadAll() {
        return $this->user && $this->user->canRead('all', $this->resourceType);
    }

    private function getRecords() {

        $records = $this->resourceClass::allAccessible($this->user);

        if ( !is_a($records, Collection::class) ) abort(500, "AuthFilter Error: Method must return a Collection");

        return $records->isNotEmpty() ? array_unique($records->pluck('id')->toArray()) : [-1];
    }
}