<?php

namespace Tests\Concerns;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Str;

trait YieldsResources
{
    /**
     * @return iterable<string, string[]>
     **/
    public static function famResourceProvider(): iterable
    {
        foreach (Resources::FAM as $resource) {
            // Resources that are not related to the application
            if (in_array($resource, ['locations', 'assister-submissions'])) {
                continue;
            }

            yield $resource => [
                $resource,
                static::relationshipMethod($resource),
                static::relationshipName($resource),
                static::modelClass($resource),
            ];
        }
    }

    /**
     * @return iterable<string, string[]>
     */
    public static function famRelatedResourceProvider(): iterable
    {
        foreach (Resources::FAM as $resource) {
            if (in_array($resource, ['locations'])) {
                continue;
            }

            yield $resource => [
                $resource,
                static::relationshipMethod($resource),
                static::relationshipName($resource),
                static::modelClass($resource),
            ];
        }
    }

    /**
     * @return iterable<string, string[]>
     */
    public static function validatableFamResourceProvider(): iterable
    {
        foreach (Resources::FAM as $resource) {
            if (in_array($resource, ['boxes', 'parts', 'locations', 'leads', 'lender-submissions', 'assister-submissions'])) {
                continue;
            }

            yield $resource => [
                $resource,
                static::relationshipMethod($resource),
                static::modelClass($resource),
            ];
        }
    }

    /**
     * @return iterable<string, string[]>
     */
    public static function flexResourceProvider(): iterable
    {
        foreach (Resources::FLEX as $resource) {
            yield $resource => [
                $resource,
                static::modelClass($resource, flex: true),
            ];
        }
    }

    /**
     * @return iterable<string, string[]>
     */
    public static function famReferenceResourceProvider(): iterable
    {
        foreach (Resources::FAM_REFERENCE as $resource) {
            yield $resource => [$resource];
        }
    }

    /**
     * @return iterable<string, string[]>
     */
    public static function famSubmissionResourceProvider(): iterable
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

    protected static function relationshipMethod(string $resource): string
    {
        return Str::camel([
            'bids' => 'bid',
            'boxes' => 'box',
            'loans' => 'loan',
        ][$resource] ?? $resource);
    }

    protected static function relationshipName(string $resource): string
    {
        return Str::kebab([
            'bids' => 'bid',
            'boxes' => 'box',
            'loans' => 'loan',
        ][$resource] ?? $resource);
    }

    protected static function modelClass(string $resource, bool $flex = false): string
    {
        $namespace = $flex ? 'App\\Models\\Flex' : 'App\\Models\\Application';

        return sprintf('%s\\%s', $namespace, Str::studly(Str::singular($resource)));
    }
}
