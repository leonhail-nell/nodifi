<?php

namespace Database\Seeds\Flex\V1\Bits;

// Sample Data from Excel File
class MainTablesSeeder extends BaseSeeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->seedFlows();
        $this->seedSteps();
        $this->seedBlocks();
        $this->mapBlockSubscription();
        $this->seedSettings();
    }

    private function seedFlows() {
        $this->insert('flows', $this->flows);
    }

    private function seedSteps() {
        $layout_ids = [$this->layouts[4], $this->layouts[4], $this->layouts[2], $this->layouts[1]];

        for ($idx=0; $idx < count($this->steps); $idx++) {
            $this->insert('steps', [
               [
                    'flow_id'   => $this->get('flows', ['slug' => $this->flows[1]['slug']])->id,
                    'layout_id' => $this->get('layouts', ['name' => $layout_ids[$idx]['name']])->id,
                    'index'     => $idx + 1,
                    'name'      => $this->steps[$idx+1]['name']
               ]
            ]);
        }
    }

    private function seedBlocks() {
        $blocks = $this->blocks;

        foreach ($blocks as $block) {
            $component_name = $block['component']['name'];
            $space_name     = $block['space']['name'];
            $order          = $block['order'];
            $step_name      = $block['step']['name'];

            $this->insert('blocks', [
                [
                    'component_id' => $this->get('components',  ['name' => $component_name])->id,
                    'space_id'     => $this->get('spaces',      ['name' => $space_name])->id,
                    'step_id'      => $this->get('steps',       ['name' => $step_name])->id,
                    'order'        => $order
                ]
            ]);
        }
    }

    private function mapBlockSubscription() {
      $mapping = [
        ['block' => $this->blocks[2], 'subscription' => $this->subscriptions[1]],
        ['block' => $this->blocks[3], 'subscription' => $this->subscriptions[2]],
        ['block' => $this->blocks[5], 'subscription' => $this->subscriptions[2]],
      ];

      $data = [];
      foreach ($mapping as $relationship) {
        $component_name = $relationship['block']['component']['name'];
        $space_name     = $relationship['block']['space']['name'];
        $step_name      = $relationship['block']['step']['name'];
        $order          = $relationship['block']['order'];

        $block_id = $this->get('blocks', [
            'component_id' => $this->get('components',  ['name' => $component_name])->id,
            'space_id'     => $this->get('spaces',      ['name' => $space_name])->id,
            'step_id'      => $this->get('steps',       ['name' => $step_name])->id,
            'order'        => $order
        ])->id;
        $subscription_id = $this->get('subscriptions', ['name' => $relationship['subscription']['name']])->id;

        $data[] = [
          'block_id' => $block_id,
          'subscription_id' => $subscription_id
        ];
      }

      $this->insert('block_subscription', $data);
    }

    private function seedSettings() {
        $block = $this->blocks[1];
        $block_id = $this->get('blocks', [
            'component_id' => $this->get('components',  ['name' => $block['component']['name']])->id,
            'space_id'     => $this->get('spaces',      ['name' => $block['space']['name']])->id,
            'step_id'      => $this->get('steps',       ['name' => $block['step']['name']])->id,
            'order'        => $block['order']
        ])->id;
        
        $settings = array_map(function($setting) use ($block_id) {
            $setting['block_id'] = $block_id;
            return $setting;
        }, $this->settings);

        $this->insert('settings', $settings);
    }
}
