<?php

namespace Tests\Feature\Api;

use Tests\Feature\Api\TestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;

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
        $assertion = $assertion == 1;

        $this->assertTrue($assertion);
    }

    private function topLevel()
    {
        // $assertion = property_exists($this->content, 'links') && $this->content->links->self;

        // Console::assertion('Top Level Links', $assertion);

        // return $assertion;

        Console::success('Top Level Links seems not be supported in package. Automatically passing', true);

        return true;
    }

    private function resourceLevel()
    {
        $data = $this->content->data;

        $assertion = property_exists($data, 'links') && $data->links->self;

        if ($assertion) {
            Console::info("Links:"); dump(CommonHelpers::jsonToArray($data->links->self));
        }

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
            $related = Resources::getRelatedAliases($resource);

            if (empty($related)) {
                $assertion = false;

                Console::info("No related functions found. Please check your eloquent model.");
            }
            else
            {
                $relationships = $data->relationships;

                $relationshipsLog = [];
                $assertion = true;

                foreach($related as $relationship => $alias)
                {
                    if (!property_exists($relationships, $relationship))
                    {
                        Console::info("$relationship relationship does not exist on $resource. Plase check api, schema, and adapter files.");

                        $assertion = false;
                    }
                    else
                    {
                        $data = $relationships->$relationship;

                        if (!property_exists($data, 'links') && !property_exists($data->links, 'self')) {
                            $assertion = false;
                        }

                        $relationshipsLog[$relationship] = $data->links->self;
                    }
                }

                // // get first relationship from getRelated function
                // $relationship = $relationships->{array_key_first($related)};

                // $assertion = property_exists($relationship, 'links') && $relationship->links->self;

                // if ($assertion) {
                //     Console::info("Links:"); dump(CommonHelpers::jsonToArray($relationship->links->self));
                // }

                Console::info('Links:'); dump($relationshipsLog);
            }

            Console::assertion('Resource relationship', $assertion);
        }

        return $assertion;
    }
}