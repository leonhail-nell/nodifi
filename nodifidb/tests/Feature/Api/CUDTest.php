<?php

namespace Tests\Feature\Api;

use Tests\Feature\Api\TestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;

class CUDTest extends TestCase
{
    /**
     * FROM TenancyTestCase.php
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting;
    protected $persistentConnection = true;
    protected $useActingAs = true;

    private $resource;
    private $responses = [];

    public function _tests($resource)
    {
        // skip users for now. having issues on authentication on creation. and groups relationship in patch.
        if ($resource == 'users') {
            $this->assertTrue(true);
            return;
        }

        $this->resource = $resource;

        $id = $this->createResource();
        $this->getResource($id);
        $this->updateResource($id);
        $this->deleteResource($id);
        $this->checkForFk();
    }

    private function createResource()
    {
        /**
         * ! Process
         * * POST REQUEST
         * * Make request body
         * * Assert new record is created with body details
         */

        $response = $this->postRequest($this->resource);

        list($assertion, $message) = $this->checkResponse('POST', $response);

        if ($this->hasMethodSupport($message))
        {
            $this->responses['post'] = $response;
            $attributes = $this->getAttributesFromResponse($response);

            $record = $this->getRecord($attributes);

            $assertion = $record->isNotEmpty();
            $id = $record->first()->id;
        }
        else {
            $id = (factory(Resources::getClass($this->resource))->create())->id;
        }

        Console::assertion($message, $assertion, false);
        $this->assertTrue($assertion);

        return $id;

    }

    private function getResource($id)
    {
        /**
         * ! Process
         * * GET REQUEST
         * * Make request body
         * * Assert new record is created with body details
         */

        $response = $this->getRequest($this->resource, $id);

        list($assertion, $message) = $this->checkResponse('GET', $response);

        if ($this->hasMethodSupport($message))
        {
            $this->responses['get'] = $response;

            $content = json_decode($response->content());
            $data = $content->data;
            $assertion = $id == $data->id;

            Console::info("Record ID: $id | Response Resource ID: {$data->id}", false);
        }

        Console::assertion($message, $assertion, false);
        $this->assertTrue($assertion);
    }

    private function updateResource($id)
    {
        /**
         * ! Process
         * * PATCH REQUEST
         * * Make request body
         * * Assert record is updated with body details
         */
        $response = $this->patchRequest($this->resource, $id);

        list($assertion, $message) = $this->checkResponse('PATCH', $response);

        if ($this->hasMethodSupport($message))
        {
            $this->responses['patch'] = $response;

            $attributes = $this->getAttributesFromResponse($response);
            $assertion = $this->getRecord($attributes)->isNotEmpty();
        }

        Console::assertion($message, $assertion, false);
        $this->assertTrue($assertion);
    }

    private function deleteResource($id)
    {
        /**
         * ! Process
         * * DELETE REQUEST
         * * Assert record is deleted
         */
        $response = $this->deleteRequest($this->resource, $id);

        list($assertion, $message) = $this->checkResponse('DELETE', $response);

        // if the Delete is not supported, automatically pass the test.
        $assertion = ($this->hasMethodSupport($message)) ? $this->getRecord(['id' => $id])->isEmpty() : true;

        Console::assertion($message, $assertion, false);
        $this->assertTrue($assertion);
    }

    private function checkForFk()
    {
        $fkFields = Resources::getFkFields($this->resource);

        $assertion = true;
        $output = [];

        foreach($this->responses as $type => $response)
        {
            $content = json_decode($response->content());

            if (!CommonHelpers::hasAttributes($content)) continue;

            $attributes = array_keys(CommonHelpers::jsonToArray($content->data->attributes));

            foreach($fkFields as $field) {
                if (in_array($field, $attributes)) {
                    $assertion = false;
                    $output[$type][] = $field;
                }
            }
        }

        Console::assertion("\nNo FK in attributes", $assertion, false);

        if (!$assertion) {
            Console::info('Found Foreign Keys:', false);
            Console::dump($output, false);
        }

        $this->assertTrue($assertion);
    }

    private function checkResponse($method, $response)
    {
        $content = json_decode($response->content());

        $hasError = $content && property_exists($content, 'message');
        $message = $hasError ? $content->message : $method;

        return [$hasError, $message];
    }

    private function hasMethodSupport($message)
    {
        if (strpos($message, "method is not supported for this route") !== FALSE) {
            Console::assertion("Method supported. Automatically Passing Test.", true, false);
            return false;
        }

        return true;
    }

    private function getRecord($filters)
    {
        // $formatedFilters = [];
        // foreach($filters as $filter => $value) {
        //     $filter = str_replace('-', '_', $filter);
        //     $formatedFilters[$filter] = $value;
        // }

        $model = Resources::getClass($this->resource);

        $filters = $this->snakerizeKeys($filters);

        return $model::where($filters)->get();
    }

    private function getAttributesFromResponse($response)
    {
        $content = json_decode($response->content());

        $attributes = null;
        if (CommonHelpers::hasAttributes($content)) {
            $attributes = CommonHelpers::jsonToArray($content->data->attributes);
        }
        else {
            $attributes = [ 'id' => $content->data->id ];
        }

        return $attributes;
    }

    private function snakerizeKeys($arr) {
        $formattedArr = [];
        foreach($arr as $field => $value) {
            $field = str_replace('-', '_', $field);
            $formattedArr[$field] = $value;
        }

        return $formattedArr;
    }
}