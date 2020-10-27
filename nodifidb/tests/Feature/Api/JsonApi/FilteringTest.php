<?php

namespace Tests\Feature\Api\JsonApi;

use Tests\Feature\Api\JsonApi\TestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\JsonApi\ValidatorsHelpers;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Http\Helpers\Tests\FactoryHelpers;
use CloudCreativity\LaravelJsonApi\Pagination\Page;

class FilteringTest extends TestCase
{
    /**
     * @param String $databaseSetting This runs AFTER all the TESTS
     * null - removes all data
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = null;
    // Sometimes there's an issue where there are too many db connections,
    // Set to true if you encouter it.
    protected $persistentConnection = true;
    protected $debug = false;

    private $resource;
    private $filters;
    private $data;

    public function _tests($resource)
    {
        if (empty(Resources::getRandomRecords($resource, [], 5))) {
            factory(Resources::getClass($resource), 5)->create();
        }

        $this->resource = $resource;

        $this->filteringResponse();
        $this->noFk();
    }

    private function filteringResponse()
    {
        // GET Random Fields for filtering
        $blacklist = config("test.tests.flex-api-filtering.settings.blacklist.{$this->resource}") ?: [];
        $filteringParams = ValidatorsHelpers::getAllowedFilteringParameters($this->resource, array_merge(['id'], $blacklist));
        $filteringParams = CommonHelpers::randomize($filteringParams, 4);

        // Get Data for filter query param
        $fields = CommonHelpers::arr_str_replace('-', '_', $filteringParams, 'values');
        $model = Resources::getModel($this->resource);

        $records = $model::selectRaw('`' . implode('`,`', $fields) . '`')->limit(mt_rand(1, 3))->get();

        $filterData = [];
        foreach($records as $record)
        {
            $record = $record->toArray();

            foreach($record as $field => $value) {
                $field = str_replace('_', '-', $field);
                $filterData[$field][] = $value;
            }
        }

        $filterQuery = [];
        foreach($filterData as $field => $values) {
            $filterQuery[] = "filter[$field]=" . urlencode(implode(',', $values));
        }

        $filterQueryParam = implode('&', $filterQuery);

        // Perform api request
        $response = $this->getRequest($this->resource, null, $filterQueryParam);
        $data = json_decode($response->content())->data;

        $assertion = true;
        foreach($filterData as $field => $values) {
            foreach($data as $record)
            {
                if (!CommonHelpers::hasAttributes(json_decode($response->content()))) continue;

                $value = $record->attributes->$field;

                if (!in_array($value, $values)) {
                    Console::info("Field [$field] value [$value] not in query param", $this->debug);
                    $assertion = false;
                    break;
                }
            }
        }

        $output = Commonhelpers::printableArr(CommonHelpers::formatAPIResponse($response, $filteringParams));
        Console::log($output, $this->debug);

        Console::assertion("Filtering Query Param", $assertion, $this->debug);

        $this->assertTrue($assertion);
    }

    private function noFk()
    {
        $foreignKeys = Resources::getFkFields($this->resource);
        $foreignKeys = CommonHelpers::arr_str_replace('_', '-', $foreignKeys, 'values');

        $assertion = false;

        if (empty($foreignKeys)) {
            $assertion = true;
        }
        else
        {
            $filterQuery = [];
            foreach($foreignKeys as $field) {
                $filterQuery[] = "filter[$field]=1";
            }

            $filterQueryParam = implode(',', $filterQuery);
            $response = $this->getRequest($this->resource, null, $filterQueryParam);
            $content = json_decode($response->content());

            if (isset($content->exception) && strpos($content->message, 'Filter parameter') !== false) {
                $assertion = true;
            }
        }

        Console::assertion('No Foreign Keys', $assertion, $this->debug);
        $this->assertTrue($assertion);
    }
}
