<?php

namespace Database\Factories\Application;

use App\Enums\CreditProposalDisclosureStatus;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\CreditProposalDisclosure>
 */
class CreditProposalDisclosureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'application_id' => Application::factory(),
            'lender_id' => Lender::factory(),
        ];
    }

    public function current()
    {
        return $this->state([
            'document_id' => $this->faker->lexify('??????'),
            'status' => CreditProposalDisclosureStatus::Current,
        ]);
    }

    public function void()
    {
        return $this->state([
            'status' => CreditProposalDisclosureStatus::Void,
        ]);
    }
}
