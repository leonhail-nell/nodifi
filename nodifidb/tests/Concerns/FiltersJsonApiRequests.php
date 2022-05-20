<?php

namespace Tests\Concerns;

use CloudCreativity\LaravelJsonApi\Testing\TestResponse;

trait FiltersJsonApiRequests
{
    public function searchWithFilter(string $filter): TestResponse
    {
        return $this->doSearch(['filter' => [$filter]]);
    }
}
