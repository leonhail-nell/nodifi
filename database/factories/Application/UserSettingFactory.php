<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;

class UserSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'bid' => $this->faker->randomElement([0, 1, null]),
            'b2b' => $this->faker->randomElement([0, 1, null]),
            'assister' => $this->faker->randomElement([0, 1, null]),
            'locked_rate' => $this->faker->randomElement([0, 1, null]),
            'locked_discount' => $this->faker->numberBetween(0, 100),
            'can_submit_app_own' => $this->faker->randomElement([0, 1]),
            'can_submit_app_others' => $this->faker->randomElement([0, 1]),
            'can_select_app_owner_own' => $this->faker->randomElement([0, 1]),
            'can_select_app_owner_others' => $this->faker->randomElement([0, 1]),
            'attach_to_users_on_applications_created' => $this->faker->randomElement([0, 1]),
            'attach_to_users_on_applications_updated' => $this->faker->randomElement([0, 1]),
            'can_select_application' => $this->faker->randomElement([0, 1]),
            'can_select_quote' => $this->faker->randomElement([0, 1]),
            'can_select_tnf' => $this->faker->randomElement([0, 1]),
            'can_select_scenario' => $this->faker->randomElement([0, 1]),
            'can_select_app_consumer_asset' => $this->faker->randomElement([0, 1]),
            'can_select_app_consumer_personal' => $this->faker->randomElement([0, 1]),
            'can_select_app_commercial_asset' => $this->faker->randomElement([0, 1]),
            'can_select_app_commercial_funding' => $this->faker->randomElement([0, 1]),
            'can_select_app_inspector' => $this->faker->randomElement([0, 1, null]),
            'can_use_document_data_via_mycrm' => false,
            'asset_broker' => $this->faker->randomElement([0, 1]),
        ];
    }
}
