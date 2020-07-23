<?php

namespace Tests\Feature\Api;

use Tests\Feature\Api\TestCase;
use App\Http\Helpers\Console;
use Illuminate\Support\Facades\Schema;
use App\Http\Helpers\Tests\CommonHelpers;

class FilteringTest extends TestCase
{
    /**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = '';

    public function _tests($resource) {
        $resourceClass = config("models.tenants.$resource");
        factory($resourceClass, 5)->create();
        $data = $resourceClass::all();

        $assertion = $this->filterTest($resource, $this->buildFilters($resource, $data));

        $this->assertTrue($assertion);
    }

    private function buildFilters($resourceName, $data)
    {
        $fields = $this->getRandFields($resourceName);

        $filters = [];
        foreach($fields as $field)
        {
            $randRow = rand(1, 3);

            $strFilter = [];
            while($randRow > 0)
            {
                $value = $data[$randRow--]->$field;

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

    private function getRandFields($resourceName)
    {
        $model = config("models.tenants.$resourceName");
        $fields = Schema::getColumnListing((new $model)->getTable());

        // remove blacklisted fields
        $blacklist = config("tests.feature.api.filtering.blacklist.$resourceName");
        $fields = array_values(array_filter($fields, function($field) use ($blacklist) {
            return isset($blacklist) && in_array($field, $blacklist) ? false : true;
        }));

        return CommonHelpers::randomize($fields);
    }

    private function filterTest($resourceName, $filterData)
    {
        list($testData, $requestParam) = $filterData;

        $response = $this->getRequest($resourceName, $requestParam);
        try {
            $data = json_decode($response->content())->data;
        } catch(\Exception $ex) {
            Console::warning($response->content());
        }

        $status = 'passing';
        $debugData = [];

        foreach ($data as $row)
        {
            $debugValues['id'] = $row->id;
            $attributes = $row->attributes;

            foreach ($testData as $field => $values)
            {
                if ($field !== 'id' && !property_exists($attributes, $field)) {
                    dump('Field not Found: ' . $field, 'In Attributes:', $attributes);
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

        Console::assertion("Filtering Call", $assertion);
        Console::info("Queried Data:");
        dump($debugData);
        Console::info("");

        return $assertion;
    }
}
