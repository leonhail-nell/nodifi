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
    protected $databaseSetting = '';
    protected $persistentConnection = true;
    protected $useActingAs = true;
    private $resource;

    public function _tests($resource)
    {
        // $resourceClass = config("models.tenants.$resource");
        $this->resource = $resource;

        $id = $this->createResource();
        $this->updateResource($id);
        $this->deleteResource($id);
    }

    private function createResource()
    {
        /**
         * ! Process
         * * POST REQUEST
         * * Make request body
         * * Assert new record is created with body details
         */

        list($response, $attributes) = $this->postRequest($this->resource);

        list($isSupported, $message) = $this->isMethodSupported('POST', $response);

        if ($isSupported)
        {
            $attributes = $this->getAttributesFromResponse($response);
            $record = $this->getRecord($attributes);

            $assertion = $record->isNotEmpty();
            $id = $record->first()->id;
        }
        else {
            // if the POST is not supported, automatically pass the test.
            $assertion = true;
            $id = (factory(Resources::getClass($this->resource))->create())->id;
        }

        Console::assertion($message, $assertion);
        $this->assertTrue($assertion);

        return $id;

    }

    private function updateResource($id)
    {
        /**
         * ! Process
         * * PATCH REQUEST
         * * Make request body
         * * Assert record is updated with body details
         */
        list($response, $attributes) = $this->patchRequest($this->resource, $id);

        list($isSupported, $message) = $this->isMethodSupported('PATCH', $response);

        if ($isSupported)
        {
            $attributes = $this->getAttributesFromResponse($response);
            $assertion = $this->getRecord($attributes)->isNotEmpty();
        }
        else {
            // if the PATCH is not supported, automatically pass the test.
            $assertion = true;
        }

        Console::assertion($message, $assertion);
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

        list($isSupported, $message) = $this->isMethodSupported('DELETE', $response);

        // if the Delete is not supported, automatically pass the test.
        $assertion = ($isSupported) ? $this->getRecord(['id' => $id])->isEmpty() : true;

        Console::assertion($message, $assertion);
        $this->assertTrue($assertion);
    }

    private function isMethodSupported($method, $response)
    {
        $content = json_decode($response->content());

        if ($content && property_exists($content, 'message'))
        {
            // if the POST is not supported, automatically pass the test.
            if (strpos($content->message, "method is not supported for this route") !== FALSE)
            {
                $isSupported = false;
                $message = "$method method: Not supported. Automatically Passing Test.";
            }
        }
        else
        {
            $isSupported = true;
            $message = "$method";
        }

        return [$isSupported, $message];
    }

    private function getRecord($filter) {
        $model = config("models.tenants.{$this->resource}");

        return $model::where($filter)->get();
    }

    private function getAttributesFromResponse($response) {
        $content = json_decode($response->content());

        $attributes = $content->data->attributes;

        return CommonHelpers::convertObjectToArray($attributes);
    }
}