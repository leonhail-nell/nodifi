<?php

declare(strict_types=1);

use App\Enums\CreditScoreType;
use App\Insights\Data\AccountInsight;
use App\Insights\Data\AddressInsight;
use App\Insights\Data\CreditScoreInsight;
use App\Insights\Data\DriversLicenceInsight;
use App\Insights\Data\EmploymentInsight;
use App\Insights\Enums\CurrentPrevious;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\ForEntity;
use App\Insights\Enums\InsightType;
use App\Insights\Http\Controllers\GetInsightsController;
use App\Models\Application\Application;
use App\Models\Application\Insight;
use App\Nodifi\Enum\Kinds\Liability;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->application = Application::factory()
        ->consumerIndividual()
        ->owned($this->resolveActor('user'))
        ->create();

    $this->date = Date::today()->endOfYear();

    $this->application->getPrimaryPerson()->insights()->saveMany([
        Insight::factory()
            ->onApplication($this->application)
            ->fromEquifax()
            ->asAccount(new AccountInsight(
                liability: Liability::creditCard(),
                financialInstitution: FinancialInstitution::ANZ(),
                otherFinancialInstitution: null,
                amount: Money::make(100_000.00),
            ))->make(),

        Insight::factory()
            ->onApplication($this->application)
            ->fromEquifax()
            ->asAddress(new AddressInsight(
                property: null,
                unitNumber: '1',
                streetNumber: '20A',
                streetName: 'Marion',
                streetType: 'Road',
                suburb: 'Netley',
                state: State::southAustralia(),
                postcode: '5037',
                countryCode: 'AU',
                type: CurrentPrevious::Current,
                firstReportedAt: Date::createFromDate(2023, 1, 1),
                lastReportedAt: $this->date,
            ))->make(),

        Insight::factory()
            ->onApplication($this->application)
            ->fromEquifax()
            ->asAddress(new AddressInsight(
                property: null,
                unitNumber: '2',
                streetNumber: '30A',
                streetName: 'Old Address Marion',
                streetType: 'Road',
                suburb: 'Netley',
                state: State::southAustralia(),
                postcode: '5037',
                countryCode: 'AU',
                type: CurrentPrevious::Current,
                firstReportedAt: Date::createFromDate(2019, 1, 1),
                lastReportedAt: Date::createFromDate(2020, 12, 31),
            ))->make(),

        Insight::factory()
            ->onApplication($this->application)
            ->fromEquifax()
            ->asCreditScore(new CreditScoreInsight(
                type: CreditScoreType::Comprehensive,
                score: 600
            ))->make(),

        Insight::factory()
            ->onApplication($this->application)
            ->fromEquifax()
            ->asCreditScore(new CreditScoreInsight(
                type: CreditScoreType::NegativeData,
                score: 700
            ))->make(),

        Insight::factory()
            ->onApplication($this->application)
            ->fromEquifax()
            ->asCreditScore(new CreditScoreInsight(
                type: CreditScoreType::One,
                score: 800
            ))->make(),

        Insight::factory()
            ->onApplication($this->application)
            ->fromEquifax()
            ->asCreditScore(new CreditScoreInsight(
                type: CreditScoreType::OnePointOne,
                score: 900
            ))->make(),

        Insight::factory()
            ->onApplication($this->application)
            ->fromEquifax()
            ->asDriversLicence(new DriversLicenceInsight(
                number: 'AB123',
                state: State::southAustralia(),
                cardNumber: 'D012345678',
                dateOfExpiry: Date::createFromDate(2024, 1, 1),
                firstReportedAt: Date::createFromDate(2023, 1, 1),
                lastReportedAt: Date::createFromDate(2023, 12, 31),
            ))->make(),

        Insight::factory()
            ->onApplication($this->application)
            ->fromEquifax()
            ->asEmployment(new EmploymentInsight(
                name: 'LMG Asset Finance',
                occupation: 'Software Engineer',
                status: CurrentPrevious::Current,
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
            ->assertJson(
                fn (AssertableJson $json) => $json
                    ->count(8)
                    ->has(
                        '0',
                        fn (AssertableJson $json) => $json
                            ->has('id')
                            ->where('for', ForEntity::Person)
                            ->has('forId')
                            ->where('dataSource', DataSource::Equifax->value)
                            ->where('type', InsightType::Account->value)
                            ->where('isHidden', false)
                            ->where('isApplied', false)
                            ->has('data.0', fn (AssertableJson $json) => $json
                                ->where('field', 'liability')
                                ->where('value', Liability::creditCard()->value))
                            ->has('data.1', fn (AssertableJson $json) => $json
                                ->where('field', 'financialInstitution')
                                ->where('value', FinancialInstitution::ANZ()->value))
                            ->has('data.2', fn (AssertableJson $json) => $json
                                ->where('field', 'otherFinancialInstitution')
                                ->where('value', null))
                            ->has('data.3', fn (AssertableJson $json) => $json
                                ->where('field', 'amount')
                                ->where('value', '100000.00'))
                    )
                    ->has(
                        '1',
                        fn (AssertableJson $json) => $json
                            ->has('id')
                            ->where('for', ForEntity::Person)
                            ->has('forId')
                            ->where('dataSource', DataSource::Equifax->value)
                            ->where('type', InsightType::Address->value)
                            ->where('isHidden', false)
                            ->where('isApplied', false)
                            ->has('data.0', fn (AssertableJson $json) => $json
                                ->where('field', 'streetNumber')
                                ->where('value', '1/20A'))
                            ->has('data.1', fn (AssertableJson $json) => $json
                                ->where('field', 'streetName')
                                ->where('value', 'Marion'))
                            ->has('data.2', fn (AssertableJson $json) => $json
                                ->where('field', 'streetType')
                                ->where('value', 'Road'))
                            ->has('data.3', fn (AssertableJson $json) => $json
                                ->where('field', 'suburb')
                                ->where('value', 'Netley'))
                            ->has('data.4', fn (AssertableJson $json) => $json
                                ->where('field', 'state')
                                ->where('value', State::southAustralia()->value))
                            ->has('data.5', fn (AssertableJson $json) => $json
                                ->where('field', 'postcode')
                                ->where('value', '5037'))
                            ->has('data.6', fn (AssertableJson $json) => $json
                                ->where('field', 'firstReportedAt')
                                ->where('value', '2023-01-01'))
                            ->has('data.7', fn (AssertableJson $json) => $json
                                ->where('field', 'lastReportedAt')
                                ->where('value', $this->date->toDateString()))
                    )
                    ->has(
                        '2',
                        fn (AssertableJson $json) => $json
                            ->has('id')
                            ->where('for', ForEntity::Person)
                            ->has('forId')
                            ->where('dataSource', DataSource::Equifax->value)
                            ->where('type', InsightType::CreditScore->value)
                            ->where('isHidden', false)
                            ->where('isApplied', true)
                            ->has('data.0', fn (AssertableJson $json) => $json
                                ->where('field', 'type')
                                ->where('value', CreditScoreType::Comprehensive->value))
                            ->has('data.1', fn (AssertableJson $json) => $json
                                ->where('field', 'score')
                                ->where('value', '600'))
                    )
                    ->has(
                        '3',
                        fn (AssertableJson $json) => $json
                            ->has('id')
                            ->where('for', ForEntity::Person)
                            ->has('forId')
                            ->where('dataSource', DataSource::Equifax->value)
                            ->where('type', InsightType::CreditScore->value)
                            ->where('isHidden', false)
                            ->where('isApplied', true)
                            ->has('data.0', fn (AssertableJson $json) => $json
                                ->where('field', 'type')
                                ->where('value', CreditScoreType::NegativeData->value))
                            ->has('data.1', fn (AssertableJson $json) => $json
                                ->where('field', 'score')
                                ->where('value', '700'))
                    )
                    ->has(
                        '4',
                        fn (AssertableJson $json) => $json
                            ->has('id')
                            ->where('for', ForEntity::Person)
                            ->has('forId')
                            ->where('dataSource', DataSource::Equifax->value)
                            ->where('type', InsightType::CreditScore->value)
                            ->where('isHidden', false)
                            ->where('isApplied', true)
                            ->has('data.0', fn (AssertableJson $json) => $json
                                ->where('field', 'type')
                                ->where('value', CreditScoreType::One->value))
                            ->has('data.1', fn (AssertableJson $json) => $json
                                ->where('field', 'score')
                                ->where('value', '800'))
                    )
                    ->has(
                        '5',
                        fn (AssertableJson $json) => $json
                            ->has('id')
                            ->where('for', ForEntity::Person)
                            ->has('forId')
                            ->where('dataSource', DataSource::Equifax->value)
                            ->where('type', InsightType::CreditScore->value)
                            ->where('isHidden', false)
                            ->where('isApplied', true)
                            ->has('data.0', fn (AssertableJson $json) => $json
                                ->where('field', 'type')
                                ->where('value', CreditScoreType::OnePointOne->value))
                            ->has('data.1', fn (AssertableJson $json) => $json
                                ->where('field', 'score')
                                ->where('value', '900'))
                    )
                    ->has(
                        '6',
                        fn (AssertableJson $json) => $json
                            ->has('id')
                            ->where('for', ForEntity::Person)
                            ->has('forId')
                            ->where('dataSource', DataSource::Equifax->value)
                            ->where('type', InsightType::DriversLicence->value)
                            ->where('isHidden', false)
                            ->where('isApplied', false)
                            ->has('data.0', fn (AssertableJson $json) => $json
                                ->where('field', 'licenceNumber')
                                ->where('value', 'AB123'))
                            ->has('data.1', fn (AssertableJson $json) => $json
                                ->where('field', 'state')
                                ->where('value', State::southAustralia()->value))
                            ->has('data.2', fn (AssertableJson $json) => $json
                                ->where('field', 'cardNumber')
                                ->where('value', 'D012345678'))
                            ->has('data.3', fn (AssertableJson $json) => $json
                                ->where('field', 'expiryDate')
                                ->where('value', '2024-01-01'))
                    )
                    ->has(
                        '7',
                        fn (AssertableJson $json) => $json
                            ->has('id')
                            ->where('for', ForEntity::Person)
                            ->has('forId')
                            ->where('dataSource', DataSource::Equifax->value)
                            ->where('type', InsightType::Employment->value)
                            ->where('isHidden', false)
                            ->where('isApplied', false)
                            ->has('data.0', fn (AssertableJson $json) => $json
                                ->where('field', 'name')
                                ->where('value', 'LMG Asset Finance'))
                            ->has('data.1', fn (AssertableJson $json) => $json
                                ->where('field', 'occupation')
                                ->where('value', 'Software Engineer'))
                            ->has('data.2', fn (AssertableJson $json) => $json
                                ->where('field', 'status')
                                ->where('value', CurrentPrevious::Current))
                            ->has('data.3', fn (AssertableJson $json) => $json
                                ->where('field', 'firstReportedAt')
                                ->where('value', '2023-01-01'))
                            ->has('data.4', fn (AssertableJson $json) => $json
                                ->where('field', 'lastReportedAt')
                                ->where('value', '2023-12-31'))
                    )
            );
    });

    it('can filter insights by type', function () {
        Passport::actingAs($this->resolveActor('user'));

        getJson(route('api.v2.applications.insights.index', [
            'application' => $this->application->guid,
            'type' => [InsightType::Address->value, InsightType::DriversLicence->value],
        ]))
            ->assertOk()
            ->assertJson(
                fn (AssertableJson $json) => $json
                    ->count(2)
                    ->has(
                        '0',
                        fn (AssertableJson $json) => $json
                            ->where('type', InsightType::Address->value)
                            ->etc()
                    )
                    ->has(
                        '1',
                        fn (AssertableJson $json) => $json
                            ->where('type', InsightType::DriversLicence->value)
                            ->etc()
                    )
            );
    });

    it('exclude address insights which is older than 4 years', function () {
        Passport::actingAs($this->resolveActor('user'));

        getJson(route('api.v2.applications.insights.index', [
            'application' => $this->application->guid,
            'type' => [InsightType::Address->value],
        ]))
            ->assertOk()
            ->assertJson(
                fn (AssertableJson $json) => $json
                    ->count(1)
                    ->has(
                        '0',
                        fn (AssertableJson $json) => $json
                            ->has('id')
                            ->where('for', ForEntity::Person)
                            ->has('forId')
                            ->where('dataSource', DataSource::Equifax->value)
                            ->where('type', InsightType::Address->value)
                            ->where('isHidden', false)
                            ->where('isApplied', false)
                            ->has('data.0', fn (AssertableJson $json) => $json
                                ->where('field', 'streetNumber')
                                ->where('value', '1/20A'))
                            ->has('data.1', fn (AssertableJson $json) => $json
                                ->where('field', 'streetName')
                                ->where('value', 'Marion'))
                            ->has('data.2', fn (AssertableJson $json) => $json
                                ->where('field', 'streetType')
                                ->where('value', 'Road'))
                            ->has('data.3', fn (AssertableJson $json) => $json
                                ->where('field', 'suburb')
                                ->where('value', 'Netley'))
                            ->has('data.4', fn (AssertableJson $json) => $json
                                ->where('field', 'state')
                                ->where('value', State::southAustralia()->value))
                            ->has('data.5', fn (AssertableJson $json) => $json
                                ->where('field', 'postcode')
                                ->where('value', '5037'))
                            ->has('data.6', fn (AssertableJson $json) => $json
                                ->where('field', 'firstReportedAt')
                                ->where('value', '2023-01-01'))
                            ->has('data.7', fn (AssertableJson $json) => $json
                                ->where('field', 'lastReportedAt')
                                ->where('value', $this->date->toDateString()))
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
