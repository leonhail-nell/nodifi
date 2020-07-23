<?php

namespace Tests\Feature\Api;

use Tests\Feature\Api\TestCase;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Flex\StepStatus;

class TestPivot extends TestCase
{
     /**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = 'retain';

    /**
     * A basic unit test example.
     *
     * @return void
     */
    public function _tests($resource)
    {
        // factory(Resources::getClass($resource))->create();

        $response = $this->getRequest("$resource/1");
        $content = json_decode($response->content());

        dump($content);

        $this->assertTrue(true);
    }
}
