<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Nodifi\Enum\Kinds\Asset as AssetEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'asset_description' => $this->faker->text(100),
            'asset_value' => $this->faker->randomFloat(),
            'bank_account_name' => $this->faker->name(),
            /** @psalm-suppress UndefinedMagicMethod */
            'bank_account_number' => $this->faker->bankAccountNumber(),
            /** @psalm-suppress UndefinedMagicMethod */
            'bsb_number' => $this->faker->bankAccountNumber(),
            'being_refinanced' => $this->faker->randomElement(config('values.boolean')),
            'being_sold_traded' => $this->faker->randomElement(config('values.boolean')),
            'covered_by_insurance' => $this->faker->randomElement(config('values.boolean')),
            'description_other' => $this->faker->text(100),
            'financial_institution' => 'Westpac',
            'make' => $this->faker->monthName(),
            'model' => $this->faker->year(),
            'other_institution' => $this->faker->name(),
            'year_of_manufacture' => $this->faker->year(),
        ];
    }

    public function withApplication()
    {
        return $this->state(fn () => [
            'application_id' => Application::factory(),
        ]);
    }

    public function investmentProperty()
    {
        return $this->state(fn () => [
            'kind_id' => (string) AssetEnum::investmentProperty(),
            'asset_value' => 123456,
        ]);
    }

    public function personalAccount()
    {
        return $this->state(fn () => [
            'kind_id' => (string) AssetEnum::personalAccount(),
            'asset_value' => 54321,
        ]);
    }

    public function ownerOccupied()
    {
        return $this->state(fn () => [
            'kind_id' => (string) AssetEnum::ownerOccupied(),
            'asset_value' => 4321,
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (Asset $asset) {
            foreach (array_keys($asset->getAttributes()) as $attribute) {
                $asset->setAttribute($attribute, null);
            }
        });
    }
}
