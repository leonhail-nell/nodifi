<?php

declare(strict_types=1);

use App\Enums\Applications\ProductType;
use App\Enums\QuoteSourceType;
use App\Models\Application\Calculator;
use App\Models\Application\QuoteSetting;
use App\Quotes\Http\Controllers\GetStandaloneQuotesController;
use App\User;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;

use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('Quotes');

beforeEach(function () {
    $this->user = $this->resolveActor('user');

    $this->user->userSetting->update([
        'can_select_quote' => 1,
    ]);
});

describe(GetStandaloneQuotesController::class, function () {
    it('authorizes the endpoint', function () {
        getJson(
            route('api.v2.standalone-quotes.index'),
        )->assertUnauthorized();
    });

    it('maps the standalone quote correctly', function () {
        Passport::actingAs($this->user);
        Date::setTestNow('2025-04-30');

        QuoteSetting::factory()
            ->secured()
            ->forJetski()
            ->create([
                'user_id' => $this->user->id,
            ]);

        Date::setTestNow('2025-04-29');

        Calculator::factory()
            ->amortisation()
            ->for($this->user)
            ->create([
                'application_id' => null,
            ]);

        Date::setTestNow('2025-04-30');

        getJson(route('api.v2.standalone-quotes.index', [
            'page' => 1,
            'per_page' => 10,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($result = $response->json()['data'])
                    ->toHaveCount(2)
                    ->and($result[0])
                    ->name->toBe("Gary's quote for a Jetski.")
                    ->productType->toBe(ProductType::ConsumerLoan->value)
                    ->loanAmount->value->toBe('4000.00')
                    ->balloon->value->toBe('200.00')
                    ->term->toBe('24 Months')
                    ->createdAt->toBe('30/04/2025')
                    ->source->toBe(QuoteSourceType::LenderComparison->value)
                    ->and($result[1])
                    ->name->toBe('Amortisation Calculator')
                    ->productType->toBe(ProductType::ChattelMortgageSSA->value)
                    ->loanAmount->value->toBe('67000.00')
                    ->balloon->value->toBe('10000.00')
                    ->term->toBe('60 Months')
                    ->createdAt->toBe('29/04/2025')
                    ->source->toBe(QuoteSourceType::LoanCalculator->value);
            });
    });

    it('returns standalone calculator only', function () {
        Passport::actingAs($this->user);

        Calculator::factory()
            ->for($this->user)
            ->amortisation()
            ->create([
                'application_id' => null,
            ]);

        $calculator = Calculator::factory()
            ->for(User::factory()->create())
            ->create();

        expect($calculator->application)->not->toBenull();

        getJson(route('api.v2.standalone-quotes.index', [
            'page' => 1,
            'per_page' => 10,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json()['data'])
                    ->toHaveCount(1);
            });
    });

    it('sorts the data to descending order', function () {
        Passport::actingAs($this->user);
        Date::setTestNow('2025-02-01');

        Calculator::factory()
            ->amortisation()
            ->for($this->user)
            ->create([
                'application_id' => null,
                'created_at' => Date::now()->subDays(31),
            ]);

        Calculator::factory()
            ->amortisation()
            ->for($this->user)
            ->create([
                'application_id' => null,
                'created_at' => Date::now()->subDays(10),
            ]);

        QuoteSetting::factory()->secured()->create([
            'created_at' => Date::now()->subDays(5),
            'user_id' => $this->user->id,
        ]);

        QuoteSetting::factory()->secured()->create([
            'created_at' => Date::now()->subDays(20),
            'user_id' => $this->user->id,
        ]);

        getJson(route('api.v2.standalone-quotes.index', [
            'page' => 1,
            'per_page' => 10,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json()['data'])
                    ->toHaveCount(4)
                    ->{0}->createdAt->toBe('27/01/2025')
                    ->{1}->createdAt->toBe('22/01/2025')
                    ->{2}->createdAt->toBe('12/01/2025')
                    ->{3}->createdAt->toBe('01/01/2025');
            });
    });

    it('returns data accessible to user', function () {
        Passport::actingAs($this->user);
        Date::setTestNow('2025-02-02');

        $quote = QuoteSetting::factory()
            ->secured()
            ->create([
                'user_id' => $this->user->id,
            ]);

        QuoteSetting::factory()
            ->unsecured()
            ->create([
                'user_id' => User::factory()->active()->create()->id,
            ]);

        Date::setTestNow('2025-02-01');

        $calc = Calculator::factory()
            ->amortisation()
            ->for($this->user)
            ->create(['application_id' => null]);

        Date::setTestNow('2025-02-02');

        Calculator::factory()
            ->amortisation()
            ->for(User::factory()->active()->create())
            ->create(['application_id' => null]);

        getJson(route('api.v2.standalone-quotes.index', [
            'page' => 1,
            'per_page' => 10,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($quote, $calc) {
                expect($result = $response->json()['data'])
                    ->toHaveCount(2)
                    ->{0}->id->toBe($quote->id)
                    ->{1}->id->toBe($calc->id);
            });
    });

    it('can filter the result by name', function () {
        Passport::actingAs($this->user);

        Calculator::factory()
            ->for($this->user)
            ->amortisation()
            ->create([
                'application_id' => null,
            ]);

        QuoteSetting::factory()
            ->unsecured()
            ->create([
                'user_id' => $this->user->id,
            ]);

        getJson(route('api.v2.standalone-quotes.index', [
            'filter' => 'Amortisation',
            'page' => 1,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json()['data'])
                    ->toHaveCount(1)
                    ->{0}->name->toBe('Amortisation Calculator');
            });
    });

    it('returns amortisation calculator only', function () {
        Passport::actingAs($this->user);

        Calculator::factory()
            ->for($this->user)
            ->propertyDevelopmentFundingWorksheet()
            ->create([
                'application_id' => null,
            ]);

        $calc = Calculator::factory()
            ->for($this->user)
            ->amortisation()
            ->create([
                'application_id' => null,
            ]);

        getJson(route('api.v2.standalone-quotes.index', [
            'page' => 1,
            'per_page' => 10,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($calc) {
                expect($response->json()['data'])
                    ->toHaveCount(1)
                    ->{0}->id->toBe($calc->id);
            });
    });

    it('disallows user if no access to quotes', function () {
        Passport::actingAs($this->user);

        $this->user->userSetting->update([
            'can_select_quote' => 0,
        ]);

        getJson(route('api.v2.standalone-quotes.index'))
            ->assertForbidden();
    });
});
