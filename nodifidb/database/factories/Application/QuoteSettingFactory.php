<?php

namespace Database\Factories\Application;

use App\Nodifi\Enum\Values\LoanProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuoteSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => 1,
            'active' => 1,
        ];
    }

    public function consumerAsset()
    {
        return $this->state(fn () => [
            'loan_product' => (string) LoanProduct::consumerAsset(),
        ]);
    }

    public function commercialAsset()
    {
        return $this->state(fn () => [
            'loan_product' => (string) LoanProduct::commercialAsset(),
        ]);
    }
}
