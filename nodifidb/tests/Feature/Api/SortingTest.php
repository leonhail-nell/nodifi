<?php

namespace Tests\Feature\Api;

use Tests\Feature\Api\TestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\ValidatorsHelpers;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use Illuminate\Http\Resources\Json\Resource;

class SortingTest extends TestCase
{
    /**
     * FROM TenancyTestCase.php
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = '';

    protected $recordLimit = 5;
    protected $resource;
    protected $sortFields;

    public function _tests($resource)
    {
        $model = Resources::getClass($resource);
        factory($model, 5)->create();

        $this->resource = $resource;
        $this->sortFields = $this->buildSortFields();

        $sortedResponseData = $this->getSortedAPIResponse();
        $sortedRecords = $this->getSortedRecords($model);

        $assertion = $this->sortTest($sortedResponseData, $sortedRecords);

        Console::assertion('Sorting Test', $assertion);

        $this->assertTrue($assertion);
    }

    private function buildSortFields()
    {
        $columns = ValidatorsHelpers::getAllowedSortingParameters($this->resource);

        $sortFields = CommonHelpers::randomize($columns, 2, function($data) {
            $sorting = ['asc', 'desc'];

            $ouput = [];
            foreach($data as $field) {
                $sort = $sorting[mt_rand(0, 1)];
                $ouput[$field] = $sort;
            }

            return $ouput;
        });

        return $sortFields;
    }

    private function getSortedApiResponse()
    {
        $response = $this->getRequest($this->resource, null, $this->buildQueryParam());
        $content = json_decode($response->content());
        $data = $content->data;

        $sortedData = [];
        foreach(array_keys($this->sortFields) as $field)
        {
            $recordLimit = 0;
            foreach($data as $record)
            {
                $attributes = $record->attributes;
                $sortedData[$field][] = ($field == 'id') ? $record->id : $attributes->$field;

                if (++$recordLimit > $this->recordLimit) { break; }
            }
        }

        return $sortedData;
    }

    private function getSortedRecords($model)
    {
        $sortFields = $this->sortFields;
        $columns = implode(',', $this->formatColumns(array_keys($sortFields)));

        $records = $model::selectRaw($columns);
        foreach($sortFields as $field => $sorting) {
            $records->orderBy($field, $sorting);
        }
        $records = $records->get();

        $data = [];
        foreach(array_keys($sortFields) as $field)
        {
            $recordLimit = 0;
            foreach($records as $record)
            {
                $data[$field][] = $record->$field;

                if (++$recordLimit > $this->recordLimit) { break; }
            }
        }

        return $data;
    }

    private function sortTest($responseData, $recordsData)
    {
        // Console::info('data:');
        // dump(['response' => $responseData, 'records' => $recordsData]);

        $fields = array_keys($this->sortFields);
        foreach($fields as $field) {
            $fromResponse = $responseData[$field];
            $fromRecords = $recordsData[$field];

            if ($fromResponse != $fromRecords) {
                return false;
            }
        }

        return true;
    }

    private function buildQueryParam()
    {
        $args = [];
        foreach($this->sortFields as $field => $sort) {
            $sortSymbol = ($sort === 'asc') ? '' : '-';
            $args[] = $sortSymbol . $field;
        }
        $args = implode(',', $args);

        return CommonHelpers::buildParams([
            'sort' => $args,
        ]);
    }

    private function formatColumns($fields)
    {
        $output = array_map(function($field) {
            return "`$field`";
        }, $fields);

        return $output;
    }
}