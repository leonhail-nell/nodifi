<?php

namespace Tests\Concerns;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Str;

trait YieldsResources
{
    /**
     * @return iterable<string, string[]>
     **/
    public function famResourceProvider(): iterable
    {
        foreach (Resources::FAM as $resource) {
            // Resources that are not related to the application
            if (in_array($resource, ['locations'])) {
                continue;
            }

            yield $resource => [$resource, $this->normaliseResource($resource)];
        }
    }

    protected function normaliseResource(string $resource): string
    {
        return Str::camel([
            'bids' => 'bid',
            'boxes' => 'box',
            'loans' => 'loan',
        ][$resource] ?? $resource);
    }
}
