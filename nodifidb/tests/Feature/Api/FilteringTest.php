<?php

namespace Tests\Feature\Api;

use Tests\Feature\Api\TestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\JsonApi\ValidatorsHelpers;
use App\Http\Helpers\Tests\CommonHelpers;

class FilteringTest extends TestCase
{
    /**
     * @param String $databaseSetting This runs AFTER all the TESTS
     * null - removes all data
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting;
    // Sometimes there's an issue where there are too many db connections,
    // Set to true if you encouter it.
    protected $persistentConnection = true;

    private $resource;
    private $filters;
    private $data;

    public function _tests($resource)
    {
        $this->resource = $resource;

        $resourceClass = Resources::getClass($resource);
        factory($resourceClass, 5)->create();

        $this->data = $resourceClass::all();
        $this->filters = $this->buildFilters($this->getRandFields());

        $assertion = $this->filterTest() && $this->foreignKeyIsNotAllowed();

        $this->assertTrue($assertion);
    }

    private function filterTest()
    {
        list($testData, $requestParam) = $this->filters;

        $response = $this->getRequest($this->resource, null, $requestParam);
        try {
            $data = json_decode($response->content())->data;
        } catch(\Exception $ex) {
            Console::warning($response->content(), false);
        }

        $status = 'passing';
        $debugData = [];

        foreach ($data as $row)
        {
            $debugValues['id'] = $row->id;
            $attributes = $row->attributes;

            foreach ($testData as $field => $values)
            {
                $field = str_replace('_', '-', $field);

                if ($field !== 'id' && !property_exists($attributes, $field)) {

                    Console::dump('Field not Found: ' . $field, false);
                    Console::dump('In Attributes:', false); Console::dump($attributes, false);

                    return false;
                }

                $debugValues[$field] = ($field != 'id') ? $attributes->$field : $row->id;

                if (!in_array($debugValues[$field], $values)) {
                    $status = 'failing';
                }
            }

            $debugData[] = $debugValues;
        }

        $assertion = ($status == 'passing') ? true : false;

        Console::assertion("Filtering Call", $assertion, false);
        Console::info("Queried Data:", false);
        Console::dump($debugData, false);
        Console::info("", false);

        return $assertion;
    }

    private function foreignKeyIsNotAllowed()
    {
        $fkFields = Resources::getTableColumns($this->resource, function($field) {
            $lastThreeChars = substr($field, -3);
            return $lastThreeChars == '_id';
        });

        $fkFields = CommonHelpers::dasherizeArr($fkFields, 'values');

        // no foreign keys for table
        if (empty($fkFields)) {
            Console::assertion("Passing Automatically. No Foreign keys Found.", true, false);
            return true;
        }

        $fields = CommonHelpers::randomize($fkFields, 2);
        $response = $this->getRequest($this->resource, null, $this->buildFilters($fields)[1]);
        $content = json_decode($response->content());

        Console::info("\nForeign Keys: ", false);
        Console::dump($fkFields, false);

        $assertion = false;
        if (property_exists($content, 'message')) {
            $message = $content->message;

            if (strpos($message, "Filter parameter") !== FALSE && strpos($message, "not allowed")) {
                $assertion = true;
            }
        }

        Console::assertion("No FK:", $assertion, false);

        return $assertion;
    }

    private function buildFilters($fields)
    {
        $filters = [];
        foreach($fields as $field)
        {
            $randRow = rand(1, 3);

            $strFilter = [];
            while($randRow > 0)
            {
                $tableField = str_replace('-', '_', $field);
                $value = $this->data[$randRow--]->$tableField;

                if (is_null($value)) {
                    continue;
                }

                $filters[$field][] = $value;
                $strFilter[] = urlencode($value);
            }

            $filters['str'][] = "filter[$field]=" . implode(',', $strFilter);
        }

        $strFilter = implode('&', $filters['str']);
        unset($filters['str']);

        return [$filters, $strFilter];
    }

    private function getRandFields()
    {
        $fields = ValidatorsHelpers::getAllowedFilteringParameters($this->resource);

        return CommonHelpers::randomize($fields);
    }
}
