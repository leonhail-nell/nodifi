<?php

namespace Database\Factories\Application;

use App\Enums\Commission\Type;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Commission as CommissionKind;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommissionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'application_id' => Application::factory(),
            'kind_id' => CommissionKind::aggregatorCommission(),
            'description' => $this->faker->text(100),
            'supplier_name' => $this->faker->name(),
            'supplier_reference' => $this->faker->name(),
            'type' => Type::Revenue,
            'expected_value_ex_gst' => $this->faker->randomFloat(),
            'date_paid' => $this->faker->date(),
            'paid_value_inc_gst' => $this->faker->randomFloat(),
            'variance_inc_gst' => $this->faker->randomFloat(),
            'created_by' => $this->faker->name(),
            'created_date' => $this->faker->date(),
            'last_updated_by' => $this->faker->name(),
            'last_updated_date' => $this->faker->date(),
            'exported_date' => $this->faker->date(),
            'external_reference' => $this->faker->name(),
            'managed_by' => $this->faker->name(),
            'partner_split_percentage' => $this->faker->randomNumber(2, true),
            'partner_split_value' => $this->faker->randomFloat(),
            'created_at' => $this->faker->date(),
            'updated_at' => $this->faker->date(),
        ];
    }
}
