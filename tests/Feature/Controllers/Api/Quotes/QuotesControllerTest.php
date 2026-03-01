<?php

declare(strict_types=1);

use App\Enums\Quote\AssetType;
use App\Enums\Quote\TermRequested;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use Illuminate\Support\Facades\Log;
use Tests\Concerns\HasQuotes;
use Tests\Concerns\MocksGuzzle;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;
use function Pest\Laravel\postJson;

uses(
    TenantedTestCase::class,
    MocksGuzzle::class,
    MocksSnowflakes::class,
    HasQuotes::class,
)->group('Services', 'Quotes');

beforeEach(function () {
    $this->travelTo('2020-01-01');
});

it('lists quotes', function (): void {
    $user = $this->resolveActor('admin');

    QuoteSetting::factory()->withQuote()->forJetski()->create(['id' => 1, 'user_id' => $user->id]);
    QuoteSetting::factory()->withQuote()->forJetski()->create(['id' => 2, 'user_id' => $user->id]);
    QuoteSetting::factory()->withQuote()->forJetski()->create(['id' => 3, 'user_id' => $user->id]);

    $this
        ->getJson(route('api.v2.quotes.index'), $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'user',
                    'name',
                    'description',
                    'amountRequired',
                    'assetType',
                    'type',
                    'results' => [
                        '*' => [
                            'lenderSlug',
                            'lenderQuoteAlgorithmSlug',
                            'name',
                            'monthlyPayment',
                            'termInMonths',
                            'interestRate',
                            'customerRate',
                            'comparisonRate',
                            'loanAmount',
                            'originationFee',
                            'bankSetupFee',
                            'amountFinanced',
                            'balloon',
                            'commission',
                        ],
                    ],
                    'createdAt',
                    'updatedAt',
                ],
            ],
        ]);
});

it('returns quote setting', function (): void {
    $user = $this->resolveActor('user');

    $user->userSetting->update([
        'can_select_quote' => 1,
    ]);

    $quote = QuoteSetting::factory()->withQuote()->forJetski()->create(['id' => 1, 'user_id' => $user->id]);

    $this
        ->getJson(route('api.v2.quotes.show', $quote->id), $this->authenticateAs($user))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())->toMatchSnapshot());
});

it('returns 403 for quote setting', function (): void {
    $quote = QuoteSetting::factory()->withQuote()->forJetski()->create(['id' => 1, 'user_id' => 1]);

    $this
        ->getJson(route('api.v2.quotes.show', $quote->id), $this->authenticateAs($this->resolveActor('user')))
        ->assertForbidden();
});

it('returns 403 when deleting quote setting', function (): void {
    $quote = QuoteSetting::factory()->withQuote()->forJetski()->create([
        'id' => 1,
        'user_id' => 1,
        'loan_product' => LoanProduct::commercialAsset()->value,
    ]);

    $this
        ->deleteJson(
            route('api.v2.quotes.delete', $quote->id),
            [],
            $this->authenticateAs($this->resolveActor('user'))
        )->assertForbidden();

    $this->assertModelExists($quote);
});

it('can delete quote setting', function (): void {
    $user = $this->resolveActor('user');

    $user->userSetting->update([
        'can_select_quote' => 1,
    ]);

    $quote = QuoteSetting::factory()->withQuote()->forJetski()->create([
        'id' => 1,
        'user_id' => $user->id,
        'loan_product' => LoanProduct::commercialAsset()->value,
    ]);

    $this
        ->deleteJson(
            route('api.v2.quotes.delete', $quote->id),
            [],
            $this->authenticateAs($user)
        )->assertOk();

    $this->assertModelMissing($quote);
});

it('returns 403 when generating a pdf', function (): void {
    $user = $this->resolveActor('user');

    $quote = QuoteSetting::factory()->withQuote()->forJetski()->create([
        'id' => 1,
        'user_id' => 1,
        'loan_product' => LoanProduct::commercialAsset()->value,
    ]);

    $this
        ->postJson(
            route('api.v2.quotes.pdf', $quote->id),
            ['lenders' => ['nod-asset-metro']],
            $this->authenticateAs($user)
        )->assertForbidden();
});

it('can generate a pdf', function (): void {
    $user = $this->resolveActor('user');

    $user->userSetting->update([
        'can_select_quote' => 1,
    ]);

    $quote = QuoteSetting::factory()->withQuote()->forJetski()->create([
        'id' => 1,
        'user_id' => $user->id,
        'loan_product' => LoanProduct::commercialAsset()->value,
    ]);

    postJson(
        route('api.v2.quotes.pdf', $quote->id),
        ['lenders' => ['nod-asset-metro']],
        $this->authenticateAs($user)
    )
        ->assertOk()
        ->assertDownload("Indicative Finance Quote - Gary's quote for a Jetski..pdf");
});

it('validates updating a quote', function ($payload, $fields) {
    $user = $this->resolveActor('admin');

    $quote = QuoteSetting::factory()->withQuote()->forJetski()->create([
        'id' => 1,
        'user_id' => $user->id,
        'loan_product' => LoanProduct::commercialAsset()->value,
    ]);

    patchJson(
        route('api.v2.quotes.edit', $quote->id),
        $payload(),
        $this->authenticateAs($user)
    )
        ->assertUnprocessable()
        ->tap(fn ($response) => $this->assertEqualsCanonicalizing($fields, array_keys($response->json()['errors'])));
})->with('modifyQuotesProvider');

it('validates the creation of a quote', function ($payload, $fields) {
    postJson(
        route('api.v2.quotes.store'),
        $payload(),
        $this->authenticateAs($this->resolveActor('admin'))
    )
        ->assertUnprocessable()
        ->tap(fn ($response) => $this->assertEqualsCanonicalizing($fields, array_keys($response->json()['errors'])));
})->with('modifyQuotesProvider');

it('sets the brokerage amount correctly', function () {
    $this->travelTo('2026-02-27');

    Log::shouldReceive('info')
        ->once()
        ->withArgs(function ($message, $context = []) {
            return str_contains($message, '"brokerage_amount": 1799.55');
        });

    postJson(
        route('api.v2.quotes.run'),
        $this->fixture('quotes/payloads/liberty-commercial-quote-4-test-20260227'),
        $this->authenticateAs($this->resolveActor('admin'))
    )->assertOk()
        ->tap(function ($response) {
            expect($response->json())
                ->results->{7}->{'name'}->toBe('Liberty Commercial')
                ->results->{7}->{'commission'}->{'value'}->toBe('1979.51');
        });
});

dataset('modifyQuotesProvider', function () {
    yield 'all bad values' => [
        fn () => [
            'loanProduct' => 'Consumer Assets',
            'assetType' => AssetType::MotorVehicle->value.'asdf',
            'saleType' => SaleType::dealer()->value.'adsf',
            'assetCondition' => Condition::new()->value.'asdf',
            'purchasePrice' => -100,
            'amountRequired' => -1,
            'deposit' => 10000001,
            'tradeInValue' => 10000001,
            'payoutAmount' => 10000001,
            'termRequested' => TermRequested::TERM_12_MONTHS->value.'asdf',
            'balloon' => -100,
            'employmentStatus' => EmploymentJobStatus::fullTime()->value.'asdf',
            'residentialStatus' => ResidentialSituation::boarder()->value.'asdf',
            'previouslyBankrupt' => 'not a boolean',
            'propertyOwner' => 'not a boolean',
            'creditStatus' => CreditStatus::noInfringements()->value.'adsf',
        ],
        [
            'loanProduct',
            'assetType',
            'saleType',
            'assetCondition',
            'purchasePrice',
            'amountRequired',
            'deposit',
            'tradeInValue',
            'payoutAmount',
            'termRequested',
            'balloon',
            'employmentStatus',
            'residentialStatus',
            'previouslyBankrupt',
            'propertyOwner',
            'creditStatus',
        ],
    ];
});
