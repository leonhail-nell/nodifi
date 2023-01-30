<?php

namespace App\JsonApi\V1;

use App\Http\Helpers\JsonApi\ValidatorsHelpers as Helper;
use CloudCreativity\LaravelJsonApi\Rules\AllowedFilterParameters;
use CloudCreativity\LaravelJsonApi\Rules\AllowedIncludePaths;
use CloudCreativity\LaravelJsonApi\Rules\AllowedSortParameters;
use CloudCreativity\LaravelJsonApi\Validation\AbstractValidators;

class BaseValidators extends AbstractValidators
{
    protected $resourceType = '';

    /**
     * The include paths a client is allowed to request.
     *
     * @var string[]|null
     *      the allowed paths, an empty array for none allowed, or null to allow all paths.
     */
    protected $allowedIncludePaths = [];

    /**
     * The sort field names a client is allowed send.
     *
     * @var string[]|null
     *      the allowed fields, an empty array for none allowed, or null to allow all fields.
     */
    protected $allowedSortParameters = null;

    protected $blacklistedSortingParameters = [];

    /**
     * The filters a client is allowed send.
     *
     * @var string[]|null
     *      the allowed filters, an empty array for none allowed, or null to allow all.
     */
    protected $allowedFilteringParameters = null;

    protected $blacklistedFilteringParameters = [];

    protected $rules = [];

    protected $queryRules = [];

    // - source: https://laravel-json-api.readthedocs.io/en/latest/basics/validators/ [Disabling or Customising Existing Values]
    // protected $validateExisting = false;

    /**
     * Get resource validation rules.
     *
     * @param  mixed|null  $record
     *      the record being updated, or null if creating a resource.
     * @return mixed
     */
    protected function rules($record = null): array
    {
        $rules = Helper::getStrictRules($this->resourceType);

        return array_merge($this->rules, $rules);
    }

    /**
     * Get query parameter validation rules.
     *
     * @return array
     */
    protected function queryRules(): array
    {
        $default = [
            'page.number' => 'filled|numeric|min:1',
            'page.size' => 'filled|numeric|between:1,800', // the max here is so we can grab entire tables of reference data in 1 request (like the 'kinds' resource)
        ];

        return array_merge($default, $this->queryRules);
    }

    /**
     * Get a rule for the allowed include paths.
     *
     * @return AllowedIncludePaths
     */
    protected function allowedIncludePaths(): AllowedIncludePaths
    {
        return new AllowedIncludePaths(Helper::getAllowedIncludePaths($this->resourceType));
    }

    /**
     * Get a rule for the allowed sort parameters.
     *
     * @return AllowedSortParameters
     */
    protected function allowedSortParameters(): AllowedSortParameters
    {
        return new AllowedSortParameters(Helper::getAllowedSortParameters($this->resourceType, $this->blacklistedSortingParameters));
    }

    /**
     * Get a rule for the allowed filtering parameters.
     *
     * @return AllowedFilterParameters
     */
    protected function allowedFilteringParameters(): AllowedFilterParameters
    {
        $filteringParams = Helper::getAllowedFilteringParameters($this->resourceType, $this->blacklistedFilteringParameters);
        $filteringParams = array_merge($filteringParams, [0]);

        return new AllowedFilterParameters($filteringParams);
    }
}
