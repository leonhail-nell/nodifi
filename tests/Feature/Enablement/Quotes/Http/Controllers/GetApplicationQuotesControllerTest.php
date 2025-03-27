<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Enums\Applications;
use App\Enums\ProductType;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Calculator;
use App\Nodifi\Enum\Values\LoanType;
use Illuminate\Support\Facades\Date;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns application quotes attached to an application', function () {
    Date::setTestNow('01-01-2022');

    $application = Application::factory()
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->has(ApplicationQuote::factory()->loanCalculator())
        ->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.quotes.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            [
                'name' => "Gary's quote for a Jetski.",
                'productType' => ProductType::Secured->value,
                'loanAmount' => [
                    'value' => '4000.00',
                ],
                'balloon' => [
                    'value' => '200.00',
                ],
                'term' => '24 Months',
                'createdAt' => '01/01/2022',
            ],
            [
                'name' => 'Amortisation Calculator',
                'productType' => Applications\ProductType::ChattelMortgageSSA->toLabel(),
                'loanAmount' => [
                    'value' => '65000.00',
                ],
                'balloon' => [
                    'value' => '10000.00',
                ],
                'term' => '60 Months',
                'createdAt' => '01/01/2022',
            ],
        ]);
});

it('returns application quotes with reasonable defaults', function () {
    Date::setTestNow('01-01-2022');

    $application = Application::factory()
        ->has(ApplicationQuote::factory()->loanCalculator())
        ->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

    Calculator::first()->update([
        'input' => null,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.quotes.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            [
                'name' => '',
                'productType' => '',
                'loanAmount' => [
                    'currency' => '$0.00',
                ],
                'balloon' => [
                    'currency' => '$0.00',
                ],
                'term' => '',
                'createdAt' => '01/01/2022',
            ],
        ]);
});

it('will filter out lender comparison quotes for business applications', function () {
    Date::setTestNow('01-01-2022');

    $application = Application::factory()
        ->commercialPaygChattelMortgage()
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->has(ApplicationQuote::factory()->loanCalculator())
        ->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

    $application->loan->update([
        'loan_type' => LoanType::unsecured()->value,
    ]);

    Passport::actingAs($actor);

    $application->refresh();

    getJson(route('api.v2.applications.enablement.quotes.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            [
                'name' => 'Amortisation Calculator',
                'productType' => Applications\ProductType::ChattelMortgageSSA->toLabel(),
                'loanAmount' => [
                    'value' => '65000.00',
                ],
                'balloon' => [
                    'value' => '10000.00',
                ],
                'term' => '60 Months',
                'createdAt' => '01/01/2022',
            ],
        ]);
});

it('will filter out lender comparison quotes for personal loan applications', function () {
    Date::setTestNow('01-01-2022');

    $application = Application::factory()
        ->withLoanSelectedLenderPlentiPersonal()
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->has(ApplicationQuote::factory()->loanCalculator())
        ->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

    Passport::actingAs($actor);

    $application->refresh();

    getJson(route('api.v2.applications.enablement.quotes.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            [
                'name' => 'Amortisation Calculator',
                'productType' => Applications\ProductType::ChattelMortgageSSA->toLabel(),
                'loanAmount' => [
                    'value' => '65000.00',
                ],
                'balloon' => [
                    'value' => '10000.00',
                ],
                'term' => '60 Months',
                'createdAt' => '01/01/2022',
            ],
        ]);
});

it('handles non-monthly frequencies', function () {
    Date::setTestNow('01-01-2022');

    $application = Application::factory()
        ->has(ApplicationQuote::factory()->loanCalculator())
        ->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

    $application->calculators->first()->update([
        'input->data->paymentFrequency' => PaymentFrequency::Fortnightly->value,
    ]);

    Passport::actingAs($actor);

    $application->refresh();

    getJson(route('api.v2.applications.enablement.quotes.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            [
                'term' => '60 Fortnights',
            ],
        ]);
});
