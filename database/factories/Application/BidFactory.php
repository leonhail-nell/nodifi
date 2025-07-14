<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\Bid;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

class BidFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'guid' => $this->faker->uuid(),
            'application_id' => Application::factory(),
            'recommendation_cost' => 'The overall upfront cost of $750 for an application and $9 monthly account keeping fee falls in line with most other consumer loan lenders. However, they do not charge the applicant.',
            'recommendation_priorities' => 'The customer stated that they would like to have a competitive interest rate & not be charged any fees for making additional repayments or paying their consumer car loan out early than the loan term.',
            'recommendation_needs_objectives' => 'Plenti will allow Ben to refinance his current lease from St George which not all lenders will do.',
            'recommendation_circumstances' => "The customer's personal circumstances have been considered, including their desire to refinance their current home loan which by reducing these repayments will help with the servicing when they lodge an application for their home loan.",
            'recommendation_other' => 'In addition to the above considerations, I have considered who will give the best chance of approval.',
            'alternative_summary' => 'Liberty was not selected as the primary lender due to my experience and conversation with Plenti and their willingness to refinance consumer loans which most consumer lenders do not do.',
            'client_lender_preference' => 'Plenti',
            'why_this_lender' => 'This is for a refinance and not all lenders refinance a vehicle for consumer finance.',
            'client_budgeted_monthly_repayment' => $this->faker->randomNumber(6),
            'client_additional_payments' => 'They would like to',
            'client_settlement' => 'As soon as possible',
            'customer_priorities_ratings' => '[Low Early Payout Fees,Lowest Repayments,Fast Settlement,Loan Flexibility,Maximum Pre-Approval Limit]',
            'other_priorities' => 'Not at this time.',
            'referral_partner_name' => 'Not Applicable',
            'referral_fee_estimate' => 0.0,
            'client_found_asset' => 0,
            'asset_preference_type' => 'Mitsubishi Trito',
            'file_url' => null,
            'tmd_client_fit' => 'No',
            'tmd_client_recommendation_reason' => 'Other',
            'tmd_client_recommendation_reason_other' => 'Safe and Reliable',
        ];
    }

    public function withApplication()
    {
        return $this->state(fn () => [
            'application_id' => Application::factory(),
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (Bid $bid) {
            foreach (array_keys($bid->getAttributes()) as $attribute) {
                $bid->setAttribute($attribute, null);
            }
        });
    }

    public function sent()
    {
        return $this->state([
            'document_sent_at' => Date::now(),
        ]);
    }

    public function signed()
    {
        return $this->state([
            'document_signed_at' => Date::now(),
        ]);
    }

    public function unsent()
    {
        return $this->state([
            'document_sent_at' => null,
        ]);
    }

    public function sentAndSigned()
    {
        return $this->state([
            'document_sent_at' => Date::now(),
            'document_signed_at' => Date::now(),
        ]);
    }

    public function sentAndUnsigned()
    {
        return $this->state([
            'document_sent_at' => Date::now(),
            'document_signed_at' => null,
        ]);
    }
}
