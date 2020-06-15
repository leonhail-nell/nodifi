<?php

namespace App\Models\Flex;

class Flow extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "{prefix}flows";

    public function steps() {
        return $this->hasMany("$this->modelPath\Step");
    }

    public static function config($id = null) {
        $config = [];
        $flows = ($id) ? [Flow::find($id)] : Flow::all();

        foreach ($flows as $flow) {
            $steps = $flow->steps()->orderBy('index')->get();

            foreach ($steps as $step) {
                $layout = $step->layout()->first();
                $step_config = [
                    'name' => $step->name,
                    'layout' => [
                        'name' => $layout->name,
                        'spaces' => []
                    ]
                ];

                $spaces = $layout->spaces()->get();

                foreach ($spaces as $space) {
                    $space_config = [
                        'name' => $space->name,
                        'blocks' => []
                    ];

                    $blocks = $space->blocks()->orderBy('order')->get();

                    foreach ($blocks as $block) {
                        $block_config = [
                            'id' => $block->id,
                            'component' => [
                                'name' => $block->component()->first()->name,
                            ],
                            'subscriptions' => []
                        ];


                        $subscriptions = $block->subscriptions()->get();

                        foreach ($subscriptions as $subscription) {
                            $block_config['subscriptions'][] = $subscription->name;
                        }

                        $space_config['blocks'][] = $block_config;
                    }

                    $step_config['layout']['spaces'][] = $space_config;
                }

                $config['flow']['steps'][] = $step_config;
            }
        }

        return json_encode($config);
    }
}
