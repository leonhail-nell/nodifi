<?php

namespace Tests\Feature\Api;

use Tests\Feature\Api\TestCase;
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
    protected $databaseSetting = 'retain';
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
        factory($model, 5)->create();

        $this->resource = $resource;
        $this->sortFields = $this->buildSortFields();

        $assertion = $this->sortTest($model) && $this->foreignKeyIsNotAllowed();

        Console::assertion('Sorting Test', $assertion);

        $this->assertTrue($assertion);
    }

    private function sortTest($model)
    {
        $responseData = array_values($this->getSortedAPIResponse());
        $recordsData = array_values($this->getSortedRecords($model, count($responseData)));

        Console::info("IDs from Response:"); dump(implode(',', $responseData));

        if (($responseData != $recordsData)) {
            dump($responseData, $recordsData);
            dump($this->records);
        }

        return ($responseData == $recordsData);
    }

    private function foreignKeyIsNotAllowed()
    {
        $fkFields = Resources::getTableColumns($this->resource, function($field) {
            $lastThreeChars = substr($field, -3);
            return $lastThreeChars === '_id';
        });

        // no foreign keys for table
        if (empty($fkFields)) {
            Console::info("Passing Automatically. No Foreign keys Found.");
            return true;
        }

        $sortFields = $this->applyRandomSorting($fkFields);
        $response = $this->getRequest($this->resource, null, $this->buildQueryParam($sortFields));
        $content = json_decode($response->content());

        Console::info("\nForeign Keys: "); dump($fkFields);

        if (property_exists($content, 'message')) {
            $message = $content->message;

            if (strpos($message, "Sort parameter") !== FALSE && strpos($message, "not allowed")) {
                return true;
            }
        }

        dump($content);

        return false;
    }

    private function getSortedApiResponse()
    {
        $response = $this->getRequest($this->resource, null, $this->buildQueryParam($this->sortFields));
        $content = json_decode($response->content());
        $data = $content->data;

        $sortedRecordIds = array_map(function($record) {
            return intval($record->id);
        }, $data);

        return $sortedRecordIds;
    }

    private function getSortedRecords($model, $limit)
    {
        $records = $model::select('id');
        foreach($this->sortFields as $field => $sorting) {
            $records->orderBy($field, $sorting);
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
        $blacklist = config("tests.feature.api.sorting.blacklist.{$this->resource}") ?: [];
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