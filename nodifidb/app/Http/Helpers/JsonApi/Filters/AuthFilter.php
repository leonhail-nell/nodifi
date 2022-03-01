<?php

namespace App\Http\Helpers\JsonApi\Filters;

use App\Http\Helpers\JsonApi\Filter;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class AuthFilter extends Filter
{
    protected $user;

    public function run()
    {
        $this->user = Auth::user();

        $defaultRecords = $this->query;
        $records = $this->canReadAll() ? $defaultRecords : ($this->getRecords() ?? $defaultRecords);

        return $records;
    }

    private function canReadAll()
    {
        return $this->user && $this->user->canRead('all', $this->resourceType);
    }

    protected function getRecords()
    {
        if (! method_exists($this->resourceClass, 'allAccessible')) {
            return;
        }

        $records = $this->resourceClass::allAccessible($this->user);

        if (! is_a($records, Collection::class)) {
            abort(500, 'AuthFilter Error: Records must be a collection');
        }

        $noRecords = [-1];
        $records = $records->isNotEmpty() ? array_unique($records->pluck('id')->toArray()) : $noRecords;

        return $this->query->whereIn('id', $records);
    }
}
