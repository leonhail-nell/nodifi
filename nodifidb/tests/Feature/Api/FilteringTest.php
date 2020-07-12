<?php

namespace Tests\Feature\Api;

use Tests\Feature\Api\TestCase;
use App\Http\Helpers\Console;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Exception;

class FilteringTest extends TestCase
{
    protected $keepTestData = false;

    public function _test($resource) {
        $filterBy = $this->buildFilters($resource);

        $resource = explode('.', $resource);
        $this->assertTrue($this->filterTest($resource[count($resource) - 1], $filterBy));
    }

    private function buildFilters($resourceName)
    {
        $resourceClass = config("models.tenants.$resourceName");
        $fields = $this->getRandFields($resourceName, $resourceClass);

        factory($resourceClass, 5)->create();
        $data = $resourceClass::all();

        $filters = [];
        foreach($fields as $field) {
            $randRow = rand(1, 3);
            while($randRow > 0) {
                $filters[$field][] = $data[$randRow--]->$field;
            }
        }

        return $filters;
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

    private function filterTest($resourceName, $filterBy)
    {
        $response = $this->filter($resourceName, $filterBy);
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

            foreach ($filterBy as $field => $values)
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
