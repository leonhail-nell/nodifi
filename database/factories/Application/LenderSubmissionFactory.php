<?php

namespace Database\Factories\Application;

use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class LenderSubmissionFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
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

    public function withApplication(?Application $application = null)
    {
        return $this->state(fn () => [
            'application_id' => $application ?: Application::factory(),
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
            'lender_id' => Lender::where('slug', LenderSlug::NowFinance->value)->value('id'),
            'active' => 1,
            'status' => LenderSubmissionStatus::lenderSubmissionSuccessful(),
        ]);
    }

    public function activeLender(LenderSlug $lender)
    {
        return $this->state(fn () => [
            'lender_id' => Lender::where('slug', $lender->value)->value('id'),
            'status' => LenderSubmissionStatus::lenderSubmissionSuccessful(),
        ])->active();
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
