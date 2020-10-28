<?php

namespace Tests\Feature\Api\JsonApi;

use Tests\Feature\Api\JsonApi\TestCase;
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
    protected $databaseSetting;
    // Sometimes there's an issue where there are too many db connections,
    // Set to true if you encouter it.
    protected $persistentConnection = true;
    private $resource;
    private $resourceClass;
    private $resourceRecord;

    public function _tests($resource)
    {
        $this->resource = $resource;
        $this->resourceClass = Resources::getClass($resource);
        $this->resourceRecord = Resources::getRandomRecords($resource) ?: factory($this->resourceClass)->create();

        $this->mustNotHaveIncludedByDefault();
        $this->includedParam();
    }

    // checks GET request w/o Include Query if it has an "included" property
    private function mustNotHaveIncludedByDefault()
    {
        $response = $this->getRequest($this->resource, $this->resourceRecord->id);

        $content = json_decode($response->content());

        $assertion = !isset($content->included);

        Console::info('Content Payload:', false);
        Console::dump($content, false);
        Console::assertion('Does not have include by default', $assertion, false);

        $this->assertTrue($assertion);
    }

    // checks if the response has an "included" property and checks for relationship
    private function includedParam()
    {
        $allowedIncludePaths = $this->getAllowedIncludePaths();

        if (empty($allowedIncludePaths)) {
            $this->getRequest($this->resource, null);
            Console::warning("Does not have relationships. Passing Automatically.", false);
            $assertion = true;
        }
        else
        {
            $params = 'include=' . $allowedIncludePaths;
            $response = $this->getRequest($this->resource, $this->resourceRecord->id, $params);

            $content = json_decode($response->content());
            $assertion = isset($content->included) && $this->hasRelationship($content->included);

            Console::info('Content Payload:', false);
            Console::dump($content, false);
            Console::assertion('Has Included Param and Relationship', $assertion, false);
        }

        $this->assertTrue($assertion);
    }

    // gets one record from included and checks for relationships property
    private function hasRelationship($included)
    {
        $record = array_pop($included);

        $relatedResources = Resources::getRelated($record->type);

        // if included resource does not have any related resources, automatically pass.
        return !empty($relatedResources) ? isset($record->relationships) : true;
    }

    private function getAllowedIncludePaths()
    {
        $allowedIncludePaths = ValidatorsHelpers::getAllowedIncludePaths($this->resource);
        $includePaths = [];
        foreach($allowedIncludePaths as $path)
        {
            $relation = $path;
            $related = Resources::getRelated($this->resource);
            foreach($related as $relationship => $alias) {
                if ($relation == $alias) {
                    $relation = $relationship;
                }
            }

            if ($this->resourceRecord->$relation()->get()->count() > 0)
            {
                $includePaths[] = $path;
            }
        }

        $includePaths = CommonHelpers::randomize($includePaths);

        return implode(',', $includePaths);
    }
}