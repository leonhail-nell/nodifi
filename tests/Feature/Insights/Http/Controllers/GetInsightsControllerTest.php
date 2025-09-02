<?php

declare(strict_types=1);

use App\Enums\CreditScoreType;
use App\Insights\Data\AccountInsight;
use App\Insights\Data\AddressInsight;
use App\Insights\Data\CreditInformationInsight;
use App\Insights\Data\CreditScore;
use App\Insights\Data\DriversLicenseInsight;
use App\Insights\Data\EmploymentInsight;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Insights\Http\Controllers\GetInsightsController;
use App\Models\Application\Application;
use App\Models\Application\Insight;
use App\Nodifi\Enum\Kinds\Liability;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->application = Application::factory()
        ->owned($this->resolveActor('user'))
        ->create();

    $this->application->insights()->saveMany([
        Insight::factory()
            ->fromEquifax()
            ->asAccount(new AccountInsight(
                liability: Liability::creditCard(),
                financialInstitution: FinancialInstitution::ANZ(),
                amount: Money::make(100_000)
            ))->make(),

        Insight::factory()
            ->fromEquifax()
            ->asAddress(new AddressInsight(
                address: '262 Marion Road, Netley, South Australia, 5037',
                firstReportedAt: Date::createFromDate(2023, 1, 1),
                lastReportedAt: Date::createFromDate(2023, 12, 31),
            ))->make(),

        Insight::factory()
            ->fromEquifax()
            ->asCreditInformation(new CreditInformationInsight(
                scores: CreditScore::collection([
                    new CreditScore(type: CreditScoreType::Comprehensive, score: 600),
                    new CreditScore(type: CreditScoreType::NegativeData, score: 625),
                    new CreditScore(type: CreditScoreType::One, score: 650),
                    new CreditScore(type: CreditScoreType::OnePointOne, score: 675),
                ])
            ))->make(),

        Insight::factory()
            ->fromEquifax()
            ->asDriversLicense(new DriversLicenseInsight(
                number: 'AB123'
            ))->make(),

        Insight::factory()
            ->fromEquifax()
            ->asEmployment(new EmploymentInsight(
                employer: 'LMG Asset Finance',
                status: IncomeSituation::current(),
                firstReportedAt: Date::createFromDate(2023, 1, 1),
                lastReportedAt: Date::createFromDate(2023, 12, 31),
            ))->make(),
    ]);
});

describe(GetInsightsController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.insights.index', [
            'application' => $this->application->guid,
        ]))->assertUnauthorized();
    });

    it('returns all insights', function () {
        Passport::actingAs($this->resolveActor('user'));

        getJson(route('api.v2.applications.insights.index', [
            'application' => $this->application->guid,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->count(5)
                ->has('0', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('dataSource', DataSource::Equifax->value)
                    ->where('type', InsightType::Account->value)
                    ->where('isHidden', false)
                    ->has('data', fn (AssertableJson $json) => $json
                        ->where('type', InsightType::Account->value)
                        ->where('liability', Liability::creditCard()->value)
                        ->where('financialInstitution', FinancialInstitution::ANZ()->value)
                        ->has('amount', fn (AssertableJson $json) => $json
                            ->where('value', '100000.00')
                            ->where('currency', '$100,000.00')
                        )
                    )
                )
                ->has('1', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('dataSource', DataSource::Equifax->value)
                    ->where('type', InsightType::Address->value)
                    ->where('isHidden', false)
                    ->has('data', fn (AssertableJson $json) => $json
                        ->where('type', InsightType::Address->value)
                        ->where('address', '262 Marion Road, Netley, South Australia, 5037')
                        ->where('firstReportedAt', '2023-01-01')
                        ->where('lastReportedAt', '2023-12-31')
                    )
                )
                ->has('2', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('dataSource', DataSource::Equifax->value)
                    ->where('type', InsightType::CreditInformation->value)
                    ->where('isHidden', false)
                    ->has('data', fn (AssertableJson $json) => $json
                        ->where('type', InsightType::CreditInformation->value)
                        ->has('scores', fn (AssertableJson $json) => $json
                            ->has('0', fn (AssertableJson $json) => $json
                                ->where('type', CreditScoreType::Comprehensive->value)
                                ->where('score', 600)
                            )
                            ->has('1', fn (AssertableJson $json) => $json
                                ->where('type', CreditScoreType::NegativeData->value)
                                ->where('score', 625)
                            )
                            ->has('2', fn (AssertableJson $json) => $json
                                ->where('type', CreditScoreType::One->value)
                                ->where('score', 650)
                            )
                            ->has('3', fn (AssertableJson $json) => $json
                                ->where('type', CreditScoreType::OnePointOne->value)
                                ->where('score', 675)
                            )
                        )
                    )
                )
                ->has('3', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('dataSource', DataSource::Equifax->value)
                    ->where('type', InsightType::DriversLicense->value)
                    ->where('isHidden', false)
                    ->has('data', fn (AssertableJson $json) => $json
                        ->where('type', InsightType::DriversLicense->value)
                        ->where('number', 'AB123')
                    )
                )
                ->has('4', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('dataSource', DataSource::Equifax->value)
                    ->where('type', InsightType::Employment->value)
                    ->where('isHidden', false)
                    ->has('data', fn (AssertableJson $json) => $json
                        ->where('type', InsightType::Employment->value)
                        ->where('employer', 'LMG Asset Finance')
                        ->where('status', IncomeSituation::current()->value)
                        ->where('firstReportedAt', '2023-01-01')
                        ->where('lastReportedAt', '2023-12-31')
                    )
                )
            );
    });

    it('can filter insights by type', function () {
        Passport::actingAs($this->resolveActor('user'));

        getJson(route('api.v2.applications.insights.index', [
            'application' => $this->application->guid,
            'type' => [InsightType::Address->value, InsightType::DriversLicense->value],
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->count(2)
                ->has('0', fn (AssertableJson $json) => $json
                    ->where('type', InsightType::Address->value)
                    ->etc()
                )
                ->has('1', fn (AssertableJson $json) => $json
                    ->where('type', InsightType::DriversLicense->value)
                    ->etc()
                )
            );
    });

    it('fails if the type filter is not a valid insight type', function () {
        Passport::actingAs($this->resolveActor('user'));

        getJson(route('api.v2.applications.insights.index', [
            'application' => $this->application->guid,
            'type' => ['something'],
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrorFor('type.0');
    });
});
