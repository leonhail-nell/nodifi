<?php

namespace Tests\Feature\Api\JsonApi;

use Tests\Feature\Api\JsonApi\TestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\ValidatorsHelpers;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;

class SortingTest extends TestCase
{
    /**
     * FROM TenancyTestCase.php
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = null;
    // Sometimes there's an issue where there are too many db connections,
    // Set this to true if you encouter it.
    protected $persistentConnection = true;

    protected $recordLimit = 5;
    protected $resource;
    protected $sortFields;
    private $records;

    public function _tests($resource)
    {
        $model = Resources::getClass($resource);

        if (empty(Resources::getRandomRecords($resource, [], 5))) {
            factory($model, 5)->create();
        }

        $this->resource = $resource;
        $this->sortFields = $this->buildSortFields();

        $this->sortTest($model);
        $this->foreignKeyIsNotAllowed();
    }

    private function sortTest($model)
    {
        list($responseData, $responseId) = array_values($this->getSortedAPIResponse());
        // $responseData = array_values($this->getSortedAPIResponse());
        $recordsData = array_values($this->getSortedRecords($model, count($responseId)));

        Console::info("Data from Response:", false);
        // Console::dump($responseData, false);
        Console::dump($responseData, false);
        // Console::dump(implode(',', $responseData), false);

        $assertion = $responseId == $recordsData;

        if (!$assertion) {
            Console::info("Response Data:", false);
            Console::dump($responseId, false);
            Console::info("Records Data:", false);
            Console::dump($recordsData, false);
            Console::info("Sorted Records Data:", false);
            Console::dump($this->records, false);
        }

        Console::assertion('Sorting Test', $assertion, false);
        $this->assertTrue($assertion);
    }

    private function foreignKeyIsNotAllowed()
    {
        $fkFields = Resources::getTableColumns($this->resource, function($field) {
            $lastThreeChars = substr($field, -3);
            return $lastThreeChars === '_id';
        });

        $assertion = false;

        $fkFields = CommonHelpers::dasherizeArr($fkFields, 'values');

        // no foreign keys for table
        if (empty($fkFields)) {

            $assertion = true;
            Console::assertion("Passing Automatically. No Foreign keys Found.", true, false);
        }
        else {

            $sortFields = $this->applyRandomSorting($fkFields);
            $response = $this->getRequest($this->resource, null, $this->buildQueryParam($sortFields));
            $content = json_decode($response->content());

            Console::info("\nForeign Keys: ", false);
            Console::dump($fkFields, false);

            if (property_exists($content, 'message')) {
                $message = $content->message;

                if (strpos($message, "Sort parameter") !== FALSE && strpos($message, "not allowed")) {
                    $assertion = true;
                }
            }
        }

        if (!$assertion) {
            Console::info("Failing. Response Payload.Content Info:", false);
            Console::dump($content, false);
        }

        Console::assertion('Foreign Key Test', $assertion, false);
        $this->assertTrue($assertion);
    }

    private function getSortedApiResponse()
    {
        // $this->sortFields = ["phone" => "desc", "email" => "desc"];

        $response = $this->getRequest($this->resource, null, $this->buildQueryParam($this->sortFields));

        $content = json_decode($response->content());
        $data = $content->data;

        $sortdata = array_keys($this->sortFields);

        if (!array_key_exists('id', $sortdata)) {
            array_push($sortdata, 'id');
        }

        $sortedRecordData = array();
        $sortedRecordIds = array();

        foreach ($data as $key => $value) {

            if (!isset($value->attributes)) continue;

            $attributes = (array) $value->attributes;
            $sortedRecordData[] = array_merge(array('id'=>$value->id), $attributes);
        }

        foreach ($sortedRecordData as $key => $sort) {

            foreach ($sort as $k => $value) {

                if ($k == 'id') {
                    $sortedRecordIds[] = (int) $value;
                }

                if (!in_array($k, $sortdata)) {

                    unset($sortedRecordData[$key][$k]);
                }

            }
        }

        return array($sortedRecordData, $sortedRecordIds);
    }

    private function getSortedRecords($model, $limit)
    {
        $records = $model::select('id');
        foreach($this->sortFields as $field => $sorting) {
            $records->orderBy(str_replace('-', '_',$field), $sorting);
        }
        // JSON API Pacakage has this behavior of sorting everything by ID in the end.
        $records = $records->orderBy('id')->get();

        $sortedRecordIds = array_map(function($record) {
            return $record['id'];
        }, $records->toArray());

        $this->records = $sortedRecordIds;

        return array_slice($sortedRecordIds, 0, $limit);
    }

    private function buildQueryParam($sortFields)
    {
        $args = [];
        foreach($sortFields as $field => $sort) {
            $sortSymbol = ($sort === 'asc') ? '' : '-';
            $args[] = $sortSymbol . $field;
        }
        $args = implode(',', $args);

        return CommonHelpers::buildParams([
            'sort' => $args,
        ]);
    }

    private function buildSortFields()
    {
        $blacklist = config("test.tests.flex-api-sorting.settings.blacklist.{$this->resource}") ?: [];
        $fields = ValidatorsHelpers::getAllowedSortParameters($this->resource, $blacklist);

        $sortFields = $this->applyRandomSorting($fields);

        return $sortFields;
    }

    private function applyRandomSorting($fields)
    {
        return CommonHelpers::randomize($fields, 2, function($data)
        {
            $sorting = ['asc', 'desc'];

            $output = [];
            foreach($data as $field) {
                $sort = $sorting[mt_rand(0, 1)];
                $output[$field] = $sort;
            }

            return $output;
        });
    }
}