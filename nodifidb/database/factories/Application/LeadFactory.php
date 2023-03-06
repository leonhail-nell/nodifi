<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\Form;
use Illuminate\Database\Eloquent\Factories\Factory;

class LeadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'application_id' => Application::factory(),
            'application_type' => 'Consumer - Individual',
            'loan_type' => 'Asset Finance',
            'form' => (string) Form::startQuote(),
            'form_version' => 1,
            'expanded' => 1,
            'finance_for_business_purposes' => null,
            'financials_available' => null,
            'person_1_first_name' => $this->faker->firstName(),
            'person_1_middle_name' => $this->faker->firstName(),
            'person_1_last_name' => $this->faker->lastName(),
            'person_1_email' => $this->faker->safeEmail(),
            'person_1_mobile' => $this->faker->e164PhoneNumber(),
            'person_1_address_1_street_number' => '262',
            'person_1_address_1_street_name' => 'Marion',
            'person_1_address_1_street_type' => 'Road',
            'person_1_address_1_suburb' => 'Netley',
            'person_1_address_1_state' => 'South Australia',
            'person_1_address_1_postcode' => '5037',
            'person_1_address_1_country' => 'Australia',
            'business_1_abn_number' => '19619419028',
            'business_1_gst_registered' => 'Yes',
            'purchase_1_purchase_price' => '50000',
        ];
    }

    public function withApplication()
    {
        return $this->state(fn () => [
            'application_id' => Application::factory(),
        ]);
    }

    public function tickNFlick()
    {
        return $this->state(fn () => [
            'form' => (string) Form::tickNFlick(),
        ]);
    }

    public function scenario()
    {
        return $this->state(fn () => [
            'form' => (string) Form::scenario(),
        ]);
    }

    public function priceMyCar()
    {
        return $this->state(fn () => [
            'form' => (string) Form::priceMyCar(),
            'person_1_mobile' => '0484371494',
        ]);
    }

    public function carBuyers()
    {
        return $this->state(fn () => [
            'form' => (string) Form::carBuyers(),
            'person_1_mobile' => '0484371494',
        ]);
    }

    public function leadify()
    {
        return $this->state(fn () => [
            'form' => (string) Form::leadify(),
            'person_1_mobile' => '0484371494',
        ]);
    }

    public function startQuote()
    {
        return $this->state(fn () => [
            'form' => (string) Form::startQuote(),
        ]);
    }

    public function withoutAddress()
    {
        return $this->state(fn () => [
            'person_1_address_1_street_number' => null,
            'person_1_address_1_street_name' => null,
            'person_1_address_1_street_type' => null,
            'person_1_address_1_suburb' => null,
            'person_1_address_1_state' => null,
            'person_1_address_1_postcode' => null,
            'person_1_address_1_country' => null,
        ]);
    }

    public function withPurchaseFields()
    {
        return $this->state(fn () => [
            'purchase_1_nvic' => 'Test',
            'purchase_1_year_of_manufacture' => '2020',
            'purchase_1_make' => 'Test',
            'purchase_1_model' => 'Test',
            'purchase_1_variant' => 'Test',
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (Lead $lead) {
            foreach (array_keys($lead->getAttributes()) as $attribute) {
                $lead->setAttribute($attribute, null);
            }
        });
    }
}
