<?php

namespace Database\Factories\Flex;

use App\Models\Flex\Flow;
use App\Models\Flex\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;

class FlowFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'slug' => $this->faker->slug(),
            'description' => $this->faker->sentence(),
            'controller' => $this->faker->word(),
        ];
    }

    public function flowMarketing()
    {
        return $this->state(fn () => [
            'slug' => 'flow-marketing',
        ]);
    }

    public function b2cConsumerFlowWithTag()
    {
        return $this->afterCreating(function (Flow $flow) {
            $flow->tags()->save(
                Tag::factory()->invite()->make()
            );
        })->state(fn () => [
            'slug' => 'b2c-consumer-asset-4',
        ]);
    }
}
