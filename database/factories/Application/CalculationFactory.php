<?php

namespace Database\Factories\Application;

use App\Nodifi\Enum\Values\ApplicationType;
use Illuminate\Database\Eloquent\Factories\Factory;

class CalculationFactory extends Factory
{
    public function definition(): array
    {
        return [
            //
        ];
    }

    public function commercialTrustIndividualTrustee()
    {
        return $this->state(fn () => [
            'application_type' => (string) ApplicationType::commercialTrustIndividualTrustee(),
        ]);
    }

    public function commercialTrustCompanyTrustee()
    {
        return $this->state(fn () => [
            'application_type' => (string) ApplicationType::commercialTrustCompanyTrustee(),
        ]);
    }
}
