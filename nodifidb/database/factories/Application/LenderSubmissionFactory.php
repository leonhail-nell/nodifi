<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class LenderSubmissionFactory extends Factory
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
            'lender_id' => Lender::factory(),
            'other_lender_name' => $this->faker->company(),
            'status' => null,
            'external_reference' => null,
            'external_data' => null,
            'lender_quote_algorithm_slug' => null,
        ];
    }

    public function withApplication(Application $application = null)
    {
        return $this->state(fn () => [
            'application_id' => $application ?? Application::factory(),
        ]);
    }

    public function active()
    {
        return $this->state(fn () => [
            'active' => 1,
        ]);
    }

    public function inactive()
    {
        return $this->state(fn () => [
            'active' => 0,
        ]);
    }

    public function activeLenderNowFinance()
    {
        return $this->state(fn () => [
            'lender_id' => Lender::fromQuoteAlgorithmSlug('api-personal-now-finance')->id,
            'active' => 1,
            'status' => LenderSubmissionStatus::lenderSubmissionSuccessful(),
        ]);
    }

    public function activeLenderAngle()
    {
        return $this->state(fn () => [
            'lender_id' => Lender::fromQuoteAlgorithmSlug('nod-asset-angle')->id,
            'active' => 1,
            'status' => LenderSubmissionStatus::lenderSubmissionSuccessful(),
        ]);
    }

    public function submissionFailedActiveLenderNowFinance()
    {
        return $this->state(fn () => [
            'lender_id' => Lender::fromQuoteAlgorithmSlug('api-personal-now-finance')->id,
            'active' => 1,
            'status' => LenderSubmissionStatus::lenderSubmissionFailed(),
        ]);
    }

    public function inactiveLenderNowFinance()
    {
        return $this->state(fn () => [
            'lender_id' => Lender::fromQuoteAlgorithmSlug('api-personal-now-finance')->id,
            'active' => 0,
        ]);
    }

    public function activeLenderNotNowFinance()
    {
        return $this->state(fn () => [
            'lender_id' => Lender::fromQuoteAlgorithmSlug('api-personal-not-now-finance')->id,
            'active' => 1,
        ]);
    }

    public function activeLenderSnowCapital()
    {
        return $this->state(fn () => [
            'lender_id' => Lender::fromQuoteAlgorithmSlug('api-personal-snow-capital')->id,
            'active' => 1,
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (LenderSubmission $lenderSubmission) {
            foreach (array_keys($lenderSubmission->getAttributes()) as $attribute) {
                $lenderSubmission->setAttribute($attribute, null);
            }
        });
    }
}
