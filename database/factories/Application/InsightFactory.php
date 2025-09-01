<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Enums\CreditScoreType;
use App\Insights\Data\AccountInsight;
use App\Insights\Data\AddressInsight;
use App\Insights\Data\CreditInformationInsight;
use App\Insights\Data\CreditScore;
use App\Insights\Data\DriversLicenseInsight;
use App\Insights\Data\EmploymentInsight;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Models\Application\Insight;
use App\Nodifi\Enum\Kinds\Liability;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Money\Money;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\Insight>
 */
class InsightFactory extends Factory
{
    public function definition(): array
    {
        return [
            'data_source' => $this->faker->randomElement(DataSource::class),
            'type' => $this->faker->randomElement(InsightType::class),
            'is_hidden' => false,
        ];
    }

    public function fromEquifax(): self
    {
        return $this->state([
            'data_source' => DataSource::Equifax,
        ]);
    }

    public function hidden(): self
    {
        return $this->state([
            'is_hidden' => true,
        ]);
    }

    public function asAccount(?AccountInsight $account = null): self
    {
        return $this
            ->state([
                'type' => InsightType::Account,
                'data' => $account ?: new AccountInsight(
                    liability: Liability::creditCard(),
                    financialInstitution: FinancialInstitution::ANZ(),
                    amount: Money::make($this->faker->randomFloat(2, 0, 100000)),
                ),
            ]);
    }

    public function asAddress(?AddressInsight $address = null): self
    {
        return $this
            ->state([
                'type' => InsightType::Address,
                'data' => $address ?: new AddressInsight(
                    address: $this->faker->address(),
                    firstReportedAt: Date::parse($this->faker->dateTimeBetween('-2 year', '-1 year')),
                    lastReportedAt: Date::parse($this->faker->dateTimeBetween('-1 year')),
                ),
            ]);
    }

    public function asCreditInformation(?CreditInformationInsight $creditInformation = null): self
    {
        return $this
            ->state([
                'type' => InsightType::CreditInformation,
                'data' => $creditInformation ?: new CreditInformationInsight(
                    scores: CreditScore::collection([
                        new CreditScore(type: CreditScoreType::Comprehensive, score: $this->faker->numberBetween(600, 700)),
                        new CreditScore(type: CreditScoreType::NegativeData, score: $this->faker->numberBetween(600, 700)),
                        new CreditScore(type: CreditScoreType::One, score: $this->faker->numberBetween(600, 700)),
                        new CreditScore(type: CreditScoreType::OnePointOne, score: $this->faker->numberBetween(600, 700)),
                    ])
                ),
            ]);
    }

    public function asDriversLicense(?DriversLicenseInsight $driversLicense = null): self
    {
        return $this
            ->state([
                'type' => InsightType::DriversLicense,
                'data' => $driversLicense ?: new DriversLicenseInsight(
                    number: Str::upper($this->faker->bothify('??####'))
                ),
            ]);
    }

    public function asEmployment(?EmploymentInsight $employment = null): self
    {
        return $this
            ->state([
                'type' => InsightType::Employment,
                'data' => $employment ?: new EmploymentInsight(
                    employer: 'LMG Asset Finance',
                    status: IncomeSituation::current(),
                    firstReportedAt: Date::parse($this->faker->dateTimeBetween('-2 year', '-1 year')),
                    lastReportedAt: Date::parse($this->faker->dateTimeBetween('-1 year')),
                ),
            ]);
    }

    public function configure(): self
    {
        return $this->afterMaking(function (Insight $insight) {
            match ($insight->type) {
                InsightType::Account => $this->asAccount(),
                InsightType::Address => $this->asAddress(),
                InsightType::CreditInformation => $this->asCreditInformation(),
                InsightType::DriversLicense => $this->asDriversLicense(),
                InsightType::Employment => $this->asEmployment(),
            };
        });
    }
}
