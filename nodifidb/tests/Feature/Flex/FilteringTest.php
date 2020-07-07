<?php

namespace Tests\Feature\Flex;

use Tests\Feature\Flex\TestCase;
use App\Http\Helpers\Console;
use Exception;

class FilteringTest extends TestCase
{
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

    public function testLayouts()
    {
        $resourceName = 'layouts';
        $resource = factory(\App\Models\Flex\Layout::class, 3)->create();
        $filterBy = [
            'name' => array($resource[0]->name),
        ];

        $this->assertTrue($this->filterTest($resourceName, $filterBy));
    }

    public function testComponents()
    {
        $resourceName = 'components';
        $resource = factory(\App\Models\Flex\Component::class, 3)->create();
        $filterBy = [
            'name' => array($resource[0]->name),
        ];

        $this->assertTrue($this->filterTest($resourceName, $filterBy));
    }

    public function testSpaces()
    {
        $resourceName = 'spaces';
        $resource = factory(\App\Models\Flex\Space::class, 3)->create();
        $filterBy = [
            'name' => array($resource[0]->name),
        ];

        $this->assertTrue($this->filterTest($resourceName, $filterBy));
    }

    public function testSubscriptions()
    {
        $resourceName = 'subscriptions';
        $resource = factory(\App\Models\Flex\Subscription::class, 3)->create();
        $filterBy = [
            'name' => array($resource[0]->name),
        ];

        $this->assertTrue($this->filterTest($resourceName, $filterBy));
    }

    public function testSteps()
    {
        $resourceName = 'steps';
        $this->seed([
            'FlexSeeder',
            'Database\Seeds\Flex\V1\Flows\Flex1Test1\Seeder',
        ]);

        $resource = \App\Models\Flex\Step::all();
        $filterBy = [
            'flow_id' => array($resource[0]->flow_id),
            'layout_id' => array($resource[0]->layout_id),
            'name' => array($resource[0]->name),
            // 'index' => array($resource[0]->index),
        ];

        $this->assertTrue($this->filterTest($resourceName, $filterBy));
    }

    public function testFlowStatuses()
    {
        $resourceName = 'flow-statuses';

        $this->seed([
            'FlexSeeder',
            'Database\Seeds\Flex\V1\Flows\Flex1Test1\Seeder',
            'FlowStepStatusSeeder'
        ]);
        $this->seed('FlowStepStatusSeeder');

        $resource = \App\Models\Flex\FlowStatus::all();
        $filterBy = [
            'application_id' => array($resource[0]->application_id),
            // 'flow_id' => array($resource[0]->flow_id),
            // 'current_step' => array($resource[1]->current_step),
        ];

        $this->assertTrue($this->filterTest($resourceName, $filterBy));
    }

    public function testStepStatuses()
    {
        $resourceName = 'step-statuses';

        $this->seed([
            'FlexSeeder',
            'Database\Seeds\Flex\V1\Flows\Flex1Test1\Seeder',
            'FlowStepStatusSeeder'
        ]);
        $this->seed('FlowStepStatusSeeder');

        $resource = \App\Models\Flex\StepStatus::all();
        $filterBy = [
            // 'application_id' => array($resource[0]->application_id),
            // 'flow_status_id' => array($resource[0]->flow_status_id),
            // 'step_id' => array($resource[0]->step_id),
            'value' => array($resource[0]->value)
        ];

        $this->assertTrue($this->filterTest($resourceName, $filterBy));
    }

    public function testBlocks()
    {
        $resourceName = 'blocks';

        $this->seed([
            'FlexSeeder',
            'Database\Seeds\Flex\V1\Flows\Flex1Test1\Seeder',
        ]);

        $resource = \App\Models\Flex\Block::all();
        $filterBy = [
            'step_id' => array($resource[0]->step_id),
            'component_id' => array($resource[0]->component_id),
            'space_id' => array($resource[0]->space_id),
            'order' => array($resource[0]->order),
        ];

        $this->assertTrue($this->filterTest($resourceName, $filterBy));
    }

    public function testSettings()
    {
        $resourceName = 'settings';

        $this->seed([
            'FlexSeeder',
            'Database\Seeds\Flex\V1\Flows\Flex1Test1\Seeder',
        ]);

        $resource = \App\Models\Flex\Setting::all();
        $filterBy = [
            'block_id' => array($resource[0]->block_id),
            'name' => array($resource[0]->name),
            'value' => array($resource[0]->value),
            'context' => array($resource[0]->context),
        ];

        $this->assertTrue($this->filterTest($resourceName, $filterBy));
    }

    private function filterTest($resourceName, $filterBy)
    {
        $response = $this->filter($resourceName, $filterBy);
        try {
            $data = json_decode($response->content())->data;
        } catch(\Exception $ex) {
            Console::warning($response->content()->message . '@' . $response->content()->file . ':' . $response->content()->line);
        }

        $status = 'passing';
        $debugData = [];
        foreach ($data as $row) {
            $debugValues['id'] = $row->id;

            foreach ($filterBy as $field => $values) {
                $debugValues[$field] = $row->attributes->$field;
                if (!in_array($debugValues[$field], $values)) {
                    $status = 'failing';
                    break;
                }
            }

            $debugData[] = $debugValues;

            if ($status == 'failing') break;
        }

        $assertion = ($status == 'passing') ? true : false;

        Console::assertion("Filtering Call", $assertion);
        Console::info("Queried Data:");
        dump($debugData);

        // Console::info(json_encode($debugData));

        return $assertion;
    }

    public function testFinished() {
        $this->cleanUp();
        $this->assertTrue(true);
    }
}
