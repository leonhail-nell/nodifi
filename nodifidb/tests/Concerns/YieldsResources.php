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

    /**
     * @return iterable<string, string[]>
     */
    public function famRelatedResourceProvider(): iterable
    {
        foreach (Resources::FAM as $resource) {
            if (in_array($resource, ['boxes', 'loans', 'locations', 'bids', 'lender-subs'])) {
                continue;
            }

            yield $resource => [$resource, $this->normaliseResource($resource)];
        }
    }

    /**
     * @return iterable<string, string[]>
     */
    public function validatableFamResourceProvider(): iterable
    {
        foreach (Resources::FAM as $resource) {
            if (in_array($resource, ['boxes', 'parts', 'locations', 'leads', 'lender-subs'])) {
                continue;
            }

            yield $resource => [$resource, $this->normaliseResource($resource)];
        }
    }

    /**
     * @return iterable<string, string[]>
     */
    public function flexResourceProvider(): iterable
    {
        foreach (Resources::FLEX as $resource) {
            yield $resource => [$resource];
        }
    }

    /**
     * @return iterable<string, string[]>
     */
    public function famReferenceResourceProvider(): iterable
    {
        foreach (Resources::FAM_REFERENCE as $resource) {
            yield $resource => [$resource];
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
