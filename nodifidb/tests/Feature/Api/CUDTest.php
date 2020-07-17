<?php

namespace Tests\Feature\Api;

use Tests\Feature\Api\TestCase;
use App\Http\Helpers\Tests\CommonHelper;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\ValidatorsHelpers;

class CUDTest extends TestCase
{
    /**
     * FROM TenancyTestCase.php
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = null;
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

        $record = $this->getRecord($attributes);
        $assertion = $record->isNotEmpty();

        Console::assertion('Created', $assertion);
        $this->assertTrue($assertion);

        return $record->first()->id;
    }

    private function updateResource($id)
    {
        /**
         * TODO: Process
         * * PATCH REQUEST
         * * Make request body
         * * Assert record is updated with body details
         */
        list($response, $attributes) = $this->patchRequest($this->resource, $id);

        $assertion = $this->getRecord($attributes)->isNotEmpty();

        Console::assertion('Updated', $assertion);
        $this->assertTrue($assertion);
    }

    private function deleteResource($id)
    {
        /**
         * TODO: Process
         * * DELETE REQUEST
         * * Assert record is deleted
         */
        $response = $this->deleteRequest($this->resource, $id);

        $assertion = $this->getRecord(['id' => $id])->isEmpty();

        Console::assertion('Deleted', $assertion);
        $this->assertTrue($assertion);
    }

    private function getRecord($filter) {
        $model = config("models.tenants.{$this->resource}");

        return $model::where($filter)->get();
    }
}