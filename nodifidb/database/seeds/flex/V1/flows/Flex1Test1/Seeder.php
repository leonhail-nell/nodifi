<?php

namespace Database\Seeds\Flex\V1\Flows\Flex1Test1;

use Illuminate\Database\Seeder as BaseSeeder;
use Database\Seeds\Flex\V1\Flows\Flex1Test1\Bits\BaseData;
use Database\Seeds\Flex\V1\Bits\BaseData as FlexData;
use App\Models\Flex\Flow;
use App\Models\Flex\Step;
use App\Models\Flex\Block;
use App\Models\Flex\Setting;

class Seeder extends BaseSeeder {

    public function run() {
        $this->seedFlows();
        $this->seedSteps();
        $this->seedBlocks();
        $this->seedSettings();
    }

    private function seedFlows() {
        $flows = BaseData::FLOWS;
        foreach ($flows as $flow) {
            (Flow::firstOrNew($flow))->save();
        }
    }

    private function seedSteps() {
        $steps = BaseData::STEPS;
        foreach ($steps as $step) {
            $_step = Step::firstOrNew($step);

            $_step->index = $step['index'];

            if ($step['flow_id']) {
                $_step->flow()->associate(Flow::find($step['flow_id']));
            }
            if ($step['layout_id']) {
            $_step->layout()->associate(FlexData::getLayout($step['layout_id']));
            }

            $_step->save();
        }
    }

    private function seedBlocks() {
        $blocks = BaseData::BLOCKS;
        foreach ($blocks as $block) {
            $subscription_id = $block['subscription_id'];
            unset($block['subscription_id']);

            $_block = Block::firstOrNew($block);

            $_block->order = $block['order'];

            if ($block['step_id']) {
                $_block->step()->associate(Step::find($block['step_id']));
            }
            if ($block['component_id']) {
                $_block->component()->associate(FlexData::getComponent($block['component_id']));
            }
            if ($block['space_id']) {
                $_block->space()->associate(FlexData::getSpace($block['space_id']));
            }

            $_block->save();

            $notExists = $_block->subscriptions()->where('subscription_id', $subscription_id)->get()->count() == 0;
            if ($subscription_id && $notExists) {
                $_block->subscriptions()->save(FlexData::getSubscription($subscription_id));
            }

            $_block->save();
        }
    }

    private function seedSettings() {
        $settings = BaseData::SETTINGS;
        foreach ($settings as $setting) {
            $_setting = new Setting([
                'name' => $setting['name'],
                'value' => $setting['value'],
                'context' => $setting['context'],
            ]);

            $_setting->block()->associate(Block::find($setting['block_id']));
            $_setting->save();
        }
    }
}