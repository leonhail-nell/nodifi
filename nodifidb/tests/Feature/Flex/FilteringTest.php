<?php

namespace Tests\Feature\Flex;

use Tests\Feature\Flex\TestCase;

class FilteringTest extends TestCase
{
    protected $keepTestData = true;

    private function filterTest($resourceName, $filterBy)
    {
        $response = $this->filter($resourceName, $filterBy);
        $data = json_decode($response->content())->data;

        foreach($data as $row) {
            foreach($filterBy as $field => $values) {
                if (!in_array($row->attributes->$field, $values)) {
                    return false;
                }
            }
        }

        return true;
    }

    // Approach 1, multiple test function for each resource

    public function testFlows()
    {
        $resourceName = 'flows';
        $resource = factory(\App\Models\Flex\Flow::class, 3)->create();
        $filterBy = [
            'controller' => array($resource[0]->controller),
            'slug' => array($resource[0]->slug, $resource[2]->slug)
        ];

        $this->assertTrue($this->filterTest($resourceName, $filterBy));
    }

    // Approach 2, single test function, 1 resources array

    public function testFiltering()
    {
        $flows = factory(\App\Models\Flex\Flow::class, 3)->create();

        $resources = array(
            'flows' => [
                'controller' => array($flows[0]->controller),
                'slug' => array($flows[0]->slug, $flows[2]->slug)
            ],
        );

        foreach($resources as $resourceName => $filterBy)  {
            $this->assertTrue($this->filterTest($resourceName, $filterBy));
        }
    }

    public function testFinished() {
        $this->cleanUp();
        $this->assertTrue(true);
    }
}
