<?php

namespace Tests\Feature\Api;

use Tests\Feature\Api\TestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\ValidatorsHelpers;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelper;
use Illuminate\Http\Resources\Json\Resource;

class LinksTest extends TestCase
{
    /**
     * FROM TenancyTestCase.php
     * Can be set to refresh / delete
     * * null - recreates database. basically cleans it up
     * * retain - retains data
     * * delete - deletes tenant and database
     */
    protected $databaseSetting = 'retain';
    private $content;

    public function _tests($resource)
    {
        $model = config("models.tenants.$resource");
        factory($model)->create();

        $response = $this->getRequest("$resource/1");
        $this->content = json_decode($response->content());

        // ! This does not test if the links are working.
        $assertion = $this->topLevel() & $this->resourceLevel() & $this->relationship($resource);

        $this->assertTrue($assertion);
    }

    private function topLevel()
    {
        $assertion = property_exists($this->content, 'links') && $this->content->links->self;

        Console::assertion('Top Level Links', $assertion);

        return $assertion;
    }

    private function resourceLevel()
    {
        $data = $this->content->data;

        $assertion = property_exists($data, 'links') && $data->links->self;

        Console::assertion('Resource Level Links', $assertion);

        return $assertion;
    }

    private function relationship($resource)
    {
        $data = $this->content->data;

        if (!property_exists($data, 'relationships')) {
            // assert true. because test does not apply if it doesn't have any relationships
            $assertion = true;
        }
        else
        {
            $relationships = $data->relationships;

            $model = Resources::getModel($resource);
            $related = $model->getRelated();

            // get first relationship from getRelated function
            $relationship = $relationships->{array_key_first($related)};

            $assertion = property_exists($relationship, 'links') && $relationship->links->self;
            Console::assertion('Resource relationship', $assertion);
        }

        return $assertion;
    }
}