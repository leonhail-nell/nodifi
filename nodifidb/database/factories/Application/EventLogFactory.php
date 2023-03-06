<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;

class EventLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'ip' => '192.168.41.1',
        ];
    }
}
