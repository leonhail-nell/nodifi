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
            if (in_array($resource, ['locations', 'assister-submissions'])) {
                continue;
            }

            yield $resource => [
                $resource,
                $this->relationshipMethod($resource),
                $this->relationshipName($resource),
                $this->modelClass($resource),
            ];
        }
    }

    /**
     * @return iterable<string, string[]>
     */
    public function famRelatedResourceProvider(): iterable
    {
        foreach (Resources::FAM as $resource) {
            if (in_array($resource, ['locations'])) {
                continue;
            }

            yield $resource => [
                $resource,
                $this->relationshipMethod($resource),
                $this->relationshipName($resource),
                $this->modelClass($resource),
            ];
        }
    }

    /**
     * @return iterable<string, string[]>
     */
    public function validatableFamResourceProvider(): iterable
    {
        foreach (Resources::FAM as $resource) {
            if (in_array($resource, ['boxes', 'parts', 'locations', 'leads', 'lender-submissions', 'assister-submissions'])) {
                continue;
            }

            yield $resource => [
                $resource,
                $this->relationshipMethod($resource),
                $this->modelClass($resource),
            ];
        }
    }

    /**
     * @return iterable<string, string[]>
     */
    public function flexResourceProvider(): iterable
    {
        foreach (Resources::FLEX as $resource) {
            yield $resource => [
                $resource,
                $this->modelClass($resource, flex: true),
            ];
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

    /**
     * @return iterable<string, string[]>
     */
    public function famSubmissionResourceProvider(): iterable
    {
        foreach (Resources::FAM as $resource) {
            if (in_array($resource, ['assister-submissions', 'lender-submissions'])) {
                yield $resource => [
                    $resource,
                    sprintf('App\\Models\\Application\\%s', Str::studly(Str::singular($resource))),
                ];
            }
        }
    }

    protected function relationshipMethod(string $resource): string
    {
        return Str::camel([
            'bids' => 'bid',
            'boxes' => 'box',
            'loans' => 'loan',
        ][$resource] ?? $resource);
    }

    protected function relationshipName(string $resource): string
    {
        return Str::kebab([
            'bids' => 'bid',
            'boxes' => 'box',
            'loans' => 'loan',
        ][$resource] ?? $resource);
    }

    protected function modelClass(string $resource, bool $flex = false): string
    {
        $namespace = $flex ? 'App\\Models\\Flex' : 'App\\Models\\Application';

        return sprintf('%s\\%s', $namespace, Str::studly(Str::singular($resource)));
    }
}
