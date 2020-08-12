<?php

namespace Tests\Feature\Api;

use Tests\Feature\Api\TestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\JsonApi\ValidatorsHelpers;
use App\Http\Helpers\Tests\CommonHelpers;

class IncludedResourcesTest extends TestCase
{
    /**
     * FROM TenancyTestCase.php
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = '';

    public function _tests($resource)
    {
        $resourceClass = Resources::getClass($resource);
        $resourceData = factory($resourceClass)->create();

        $resource = explode('.', $resource);
        $resource = $resource[count($resource) - 1];

        // $this->mustNotHaveIncludedByDefault($this->makeRequest($resource, $resourceData, [])); // all records
        $this->mustNotHaveIncludedByDefault($this->makeRequest("$resource/1", $resourceData, [])); // 1 record

        // $this->includedParam($this->makeRequest($resource, $resourceData, [ // all records
        //     'include' => $this->getAllowedIncludePaths($resource)
        // ]));
        $this->includedParam($this->makeRequest("$resource/1", $resourceData, [ // 1 record
            'include' => $this->getAllowedIncludePaths($resource)
        ]));
    }

    // checks GET request w/o Include Query if it has an "included" property
    private function mustNotHaveIncludedByDefault($response)
    {
        $content = json_decode($response->content());

        $assertion = !isset($content->included);

        Console::assertion('Does not have include by default', $assertion);

        $this->assertTrue($assertion);
    }

    // checks if the response has an "included" property and checks for relationship
    private function includedParam($response)
    {
        $content = json_decode($response->content());

        $assertion = isset($content->included) && $this->hasRelationship($content->included);

        // dump($content->included);

        Console::assertion('Has Included Param and Relationship', $assertion);

        $this->assertTrue($assertion);
    }

    // gets one record from included and checks for relationships property
    private function hasRelationship($included)
    {
        $record = array_pop($included);

        return isset($record->relationships);
    }

    private function makeRequest($resource, $data, $paramData)
    {
        $params = CommonHelpers::buildParams($paramData);

        return $this->getRequest($resource, $params);
    }

    private function getAllowedIncludePaths($resource)
    {
        $allowedIncludePaths = CommonHelpers::randomize(ValidatorsHelpers::getAllowedIncludePaths($resource));

        return implode(',', $allowedIncludePaths);
    }
}