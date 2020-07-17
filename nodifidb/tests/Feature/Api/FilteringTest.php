<?php

namespace Tests\Feature\Api;

use Tests\Feature\Api\TestCase;
use App\Http\Helpers\Console;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Exception;

class FilteringTest extends TestCase
{
    /**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = 'retain';

    public function _tests($resource) {
        $assertion = $this->filterTest($resource, $this->buildFilters($resource));

        $this->assertTrue($assertion);
    }

    private function buildFilters($resourceName)
    {
        $resourceClass = config("models.tenants.$resourceName");
        $fields = $this->getRandFields($resourceName, $resourceClass);

        factory($resourceClass, 5)->create();
        $data = $resourceClass::all();

        $filters = [];
        foreach($fields as $field)
        {
            $randRow = rand(1, 3);

            $filter = [];
            while($randRow > 0)
            {
                $value = $data[$randRow--]->$field;

                $filters[$field][] = $value;
                $filter[] = urlencode($value);
            }

            $filters['str'][] = "filter[$field]=" . implode(',', $filter);
        }

        $strFilter = implode('&', $filters['str']);
        unset($filters['str']);

        return [$filters, $strFilter];
    }

    private function getRandFields($resourceName, $resourceClass)
    {
        $blacklist = config("tests.feature.api.filtering.blacklist.$resourceName");

        $fields = Schema::getColumnListing((new $resourceClass)->getTable());
        $fields = array_values(array_filter($fields, function($field) use ($blacklist) {
            return isset($blacklist) && in_array($field, $blacklist) ? false : true;
        }));

        $fieldCount = 2;/* rand(1, 3); */
        $randomFields = [];
        for ($count = 1; $count <= $fieldCount; $count++) {
            $randomFields[] = $fields[rand(0, count($fields) - 1)];
        }

        return $randomFields;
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
                if ($field !== 'id' && !isset($attributes->$field)) {
                    dump('Field not Found / Null: ' . $field, 'In Attributes:', $attributes);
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
