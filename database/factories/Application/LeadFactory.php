<?php

namespace Database\Factories\Application;

use App\Enums\Leads\BestTimeToContact;
use App\Enums\Leads\Purpose;
use App\Enums\Leads\Source;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use Illuminate\Database\Eloquent\Factories\Factory;

class LeadFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'application_id' => Application::factory(),
            'application_type' => 'Consumer - Individual',
            'loan_type' => 'Asset Finance',
            'best_time_to_contact' => BestTimeToContact::Lunchtime,
            'contact_attempts' => 0,
            'purpose' => Purpose::MotorVehicle,
            'source' => Source::ReferralAssetFinanceExchange,
            'form' => (string) Form::startQuote(),
            'form_version' => 1,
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

    public function expanded()
    {
        return $this->state([
            'expanded' => 1,
        ]);
    }

    public function tickNFlick()
    {
        return $this->state(fn () => [
            'form' => (string) Form::tickNFlick(),
        ]);
    }

    public function nodifiCrm()
    {
        return $this->state(fn () => [
            'form' => (string) Form::nodifiCRM(),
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

    public function consumerIndividual(array $attributes = [])
    {
        return $this->state(array_merge([
            'application_type' => ApplicationType::consumerIndividual()->value,
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::No->value,
            'person_1_first_name' => 'Leopold',
            'person_1_middle_name' => null,
            'person_1_last_name' => 'McGarry',
            'person_1_email' => 'leo.mcgarry@westwing.test',
            'person_1_mobile' => '0400123456',
        ], $attributes));
    }

    public function commercialCompany(array $attributes = [])
    {
        return $this->state(array_merge([
            'application_type' => ApplicationType::commercialCompany()->value,
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::Yes->value,
            'person_1_first_name' => 'Lawrence',
            'person_1_middle_name' => null,
            'person_1_last_name' => 'Collier',
            'person_1_email' => 'lawrence.collier@colliermills.test',
            'person_1_mobile' => '0412345678',
        ], $attributes));
    }

    public function commercialTrustIndividualTrustee(array $attributes = [])
    {
        return $this->state(array_merge([
            'application_type' => ApplicationType::commercialTrustIndividualTrustee()->value,
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::Yes->value,
            'person_1_first_name' => 'Lawrence',
            'person_1_middle_name' => null,
            'person_1_last_name' => 'Collier',
            'person_1_email' => 'lawrence.collier@colliermills.test',
            'person_1_mobile' => '0412345678',
        ]), $attributes);
    }

    public function commercialTrustCompanyTrustee(array $attributes = [])
    {
        return $this->state(array_merge([
            'application_type' => ApplicationType::commercialTrustCompanyTrustee()->value,
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::Yes->value,
            'person_1_first_name' => 'Lawrence',
            'person_1_middle_name' => null,
            'person_1_last_name' => 'Collier',
            'person_1_email' => 'lawrence.collier@colliermills.test',
            'person_1_mobile' => '0412345678',
        ]), $attributes);
    }

    public function commercialPartnership(array $attributes = [])
    {
        return $this->state(array_merge([
            'application_type' => ApplicationType::commercialPartnership()->value,
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::Yes->value,
            'person_1_first_name' => 'Lawrence',
            'person_1_middle_name' => null,
            'person_1_last_name' => 'Collier',
            'person_1_email' => 'lawrence.collier@colliermills.test',
            'person_1_mobile' => '0412345678',
        ]), $attributes);
    }

    public function withoutApplication()
    {
        return $this->state([
            'application_id' => null,
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (Lead $lead) {
            $fields = collect(array_keys($lead->getAttributes()))
                ->reject(fn ($attribute) => in_array($attribute, [
                    'contact_attempts',
                ]))
                ->values();

            foreach ($fields as $attribute) {
                $lead->setAttribute($attribute, null);
            }
        });
    }

    public function commercialSoleTrader(array $attributes = [])
    {
        return $this->state(array_merge([
            'application_type' => ApplicationType::commercialSoleTrader()->value,
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::Yes->value,
            'person_1_first_name' => 'Jane',
            'person_1_middle_name' => null,
            'person_1_last_name' => 'Smith',
            'person_1_email' => 'johnsmith@emailaddress.com',
            'person_1_mobile' => '0413688492',
        ], $attributes));
    }

    public function commercialPAYGChattelMortage(array $attributes = [])
    {
        return $this->state(array_merge([
            'application_type' => ApplicationType::commercialPAYGChattelMortgage()->value,
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::Yes->value,
            'person_1_first_name' => 'Mickey',
            'person_1_middle_name' => null,
            'person_1_last_name' => 'Mouse',
            'person_1_email' => 'mickeymousehere@disneytest.com',
            'person_1_mobile' => '0412345678',
        ], $attributes));
    }
}
