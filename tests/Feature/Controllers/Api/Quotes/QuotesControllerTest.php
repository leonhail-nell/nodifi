<?php

declare(strict_types=1);

use App\Enums\Quote\AssetType;
use App\Enums\Quote\TermRequested;
use App\Models\Application\Quote;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Lottery;
use Illuminate\Support\Str;
use Psr\Http\Message\RequestInterface;
use Tests\Concerns\MocksGuzzle;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\patchJson;
use function Pest\Laravel\postJson;

uses(
    TenantedTestCase::class,
    MocksGuzzle::class,
    MocksSnowflakes::class,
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

it('can run quote', function (): void {
    Lottery::alwaysWin();

    config(['features.quotes.fetch_from_lightning' => true]);

    $this->mockGuzzle(
        responses: [
            new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
            new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
        ],
        middleware: [
            Middleware::tap(before: function (RequestInterface $request) {
                if ($request->getUri()->getPath() === '/v1/quotes/run') {
                    parse_str((string) $request->getBody(), $body);

                    expect($body)->toMatchSnapshot();
                }
            }),
        ],
    );

    $user = $this->resolveActor('admin');

    $this
        ->postJson(
            route('api.v2.quotes.run'),
            [
                'loanProduct' => 'Consumer Asset',
                'assetType' => AssetType::MotorVehicle->value,
                'saleType' => SaleType::dealer()->value,
                'assetCondition' => Condition::new()->value,
                'purchasePrice' => 10000,
                'amountRequired' => 10000,
                'deposit' => 0,
                'tradeInValue' => 0,
                'payoutAmount' => 0,
                'termRequested' => TermRequested::TERM_12_MONTHS->value,
                'balloonRequested' => 0,
                'employmentStatus' => EmploymentJobStatus::fullTime()->value,
                'residentialStatus' => ResidentialSituation::boarder()->value,
                'previouslyBankrupt' => false,
                'propertyOwner' => false,
                'creditStatus' => CreditStatus::noInfringements()->value,
            ],
            $this->authenticateAs($user))
        ->assertOk()
        ->assertJsonStructure([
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
            'balloonRequested',
            'employmentStatus',
            'residentialStatus',
            'previouslyBankrupt',
            'propertyOwner',
            'creditStatus',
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
        ]);

    Lottery::determineResultsNormally();
});

it('can store quote setting', function (): void {
    Lottery::alwaysWin();

    config(['features.quotes.fetch_from_lightning' => true]);

    $this->mockGuzzle(
        responses: [
            new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
            new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
        ],
        middleware: [
            Middleware::tap(before: function (RequestInterface $request) {
                if ($request->getUri()->getPath() === '/v1/quotes/run') {
                    parse_str((string) $request->getBody(), $body);

                    unset($body['guid']);

                    expect($body)->toMatchSnapshot();
                }
            }),
        ],
    );

    $user = $this->resolveActor('admin');

    $this
        ->postJson(
            route('api.v2.quotes.store'),
            [
                'loanProduct' => 'Consumer Asset',
                'assetType' => AssetType::MotorVehicle->value,
                'saleType' => SaleType::dealer()->value,
                'assetCondition' => Condition::new()->value,
                'purchasePrice' => 10000,
                'amountRequired' => 10000,
                'deposit' => 0,
                'tradeInValue' => 0,
                'payoutAmount' => 0,
                'termRequested' => TermRequested::TERM_12_MONTHS->value,
                'balloonRequested' => 0,
                'employmentStatus' => EmploymentJobStatus::fullTime()->value,
                'residentialStatus' => ResidentialSituation::boarder()->value,
                'previouslyBankrupt' => false,
                'propertyOwner' => false,
                'creditStatus' => CreditStatus::noInfringements()->value,
                'brokerageAmount' => 54000,
                'brokerageMethod' => '%',
            ],
            $this->authenticateAs($user)
        )
        ->assertCreated()
        ->assertJsonStructure([
            'id',
            'user',
            'name',
            'description',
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
        ]);

    Lottery::determineResultsNormally();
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

it('returns template with fresh data', function (): void {
    Lottery::alwaysWin();

    config(['features.quotes.fetch_from_lightning' => true]);

    $this->mockGuzzle([
        new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
        new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
    ]);

    $user = $this->resolveActor('user');

    $user->userSetting->update([
        'can_select_quote' => 1,
    ]);

    $quote = QuoteSetting::factory()->withQuote()->forJetski()->create(['id' => 1, 'user_id' => $user->id, 'template' => 1]);

    $this
        ->getJson(route('api.v2.quotes.show', $quote->id), $this->authenticateAs($user))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())->toMatchSnapshot());

    assertDatabaseCount(Quote::class, 1);
    expect(Quote::first()->results)->not->toBeNull();

    Lottery::determineResultsNormally();
});

it('returns 403 for quote setting', function (): void {
    $quote = QuoteSetting::factory()->withQuote()->forJetski()->create(['id' => 1, 'user_id' => 1]);

    $this
        ->getJson(route('api.v2.quotes.show', $quote->id), $this->authenticateAs($this->resolveActor('user')))
        ->assertForbidden();
});

it('returns 403 when editing quote setting', function (): void {
    Lottery::alwaysWin();

    config(['features.quotes.fetch_from_lightning' => true]);

    $this->mockGuzzle([
        new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
        new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
    ]);

    $quote = QuoteSetting::factory()->withQuote()->forJetski()->create([
        'id' => 1,
        'user_id' => 1,
        'loan_product' => LoanProduct::commercialAsset()->value,
    ]);

    $this
        ->patchJson(route('api.v2.quotes.edit', $quote->id), [
            'loanProduct' => 'Consumer Asset',
            'assetType' => AssetType::MotorVehicle->value,
            'saleType' => SaleType::dealer()->value,
            'assetCondition' => Condition::new()->value,
            'purchasePrice' => 10000,
            'amountRequired' => 10000,
            'deposit' => 0,
            'tradeInValue' => 0,
            'payoutAmount' => 0,
            'termRequested' => TermRequested::TERM_12_MONTHS->value,
            'balloonRequested' => 0,
            'employmentStatus' => EmploymentJobStatus::fullTime()->value,
            'residentialStatus' => ResidentialSituation::boarder()->value,
            'previouslyBankrupt' => false,
            'propertyOwner' => false,
            'creditStatus' => CreditStatus::noInfringements()->value,
            'brokerageAmount' => 54000,
            'brokerageMethod' => '%',
        ], $this->authenticateAs($this->resolveActor('user')))
        ->assertForbidden();

    $this->assertEquals("Gary's quote for a Jetski.", $quote->name);

    Lottery::determineResultsNormally();
});

it('can edit quote setting', function (): void {
    Lottery::alwaysWin();

    config(['features.quotes.fetch_from_lightning' => true]);

    $this->mockGuzzle([
        new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
        new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
    ]);

    $user = $this->resolveActor('user');

    $user->userSetting->update([
        'can_select_quote' => 1,
    ]);

    $quote = QuoteSetting::factory()->withQuote()->forJetski()->create([
        'id' => 1,
        'user_id' => $user->id,
        'loan_product' => LoanProduct::commercialAsset()->value,
    ]);

    $result = $this
        ->patchJson(route('api.v2.quotes.edit', $quote->id), [
            'name' => 'Basil Fawlty',
            'description' => 'whatever',
            'loanProduct' => 'Consumer Asset',
            'assetType' => AssetType::MotorVehicle->value,
            'saleType' => SaleType::dealer()->value,
            'assetCondition' => Condition::new()->value,
            'purchasePrice' => 20000,
            'amountRequired' => 10000,
            'deposit' => 0,
            'vehicleYear' => '2022',
            'tradeInValue' => 0,
            'payoutAmount' => 0,
            'termRequested' => TermRequested::TERM_12_MONTHS->value,
            'balloonRequested' => 3371.1,
            'employmentStatus' => EmploymentJobStatus::fullTime()->value,
            'residentialStatus' => ResidentialSituation::boarder()->value,
            'previouslyBankrupt' => false,
            'propertyOwner' => false,
            'creditStatus' => CreditStatus::noInfringements()->value,
            'creditScore' => '1200',
        ], $this->authenticateAs($this->resolveActor('user')))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())->toMatchSnapshot());

    $this->assertEquals('Basil Fawlty', $result->json()['name']);

    Lottery::determineResultsNormally();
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
    Storage::fake();

    $user = $this->resolveActor('user');

    $user->userSetting->update([
        'can_select_quote' => 1,
    ]);

    $quote = QuoteSetting::factory()->withQuote()->forJetski()->create([
        'id' => 1,
        'user_id' => $user->id,
        'loan_product' => LoanProduct::commercialAsset()->value,
    ]);

    $response = $this
        ->postJson(
            route('api.v2.quotes.pdf', $quote->id),
            ['lenders' => ['nod-asset-metro']],
            $this->authenticateAs($user)
        )->assertOk();

    Storage::assertExists(Str::after($response['file-url'], 'assets/'));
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

it('can determine whether the user is asset broker or not', function (
    ?int $assetBroker,
    string $expected,
): void {
    Lottery::alwaysWin();

    config(['features.quotes.fetch_from_lightning' => true]);

    $this->mockGuzzle([
        new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
        new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
    ]);

    $user = $this->resolveActor('user');

    $user->userSetting->update([
        'can_select_quote' => 1,
        'asset_broker' => $assetBroker,
    ]);

    $quote = QuoteSetting::factory()->withQuote()->forJetski()->create([
        'id' => 1,
        'user_id' => $user->id,
        'loan_product' => LoanProduct::commercialAsset()->value,
    ]);

    $result = $this
        ->patchJson(route('api.v2.quotes.edit', $quote->id), [
            'name' => 'Basil Fawlty',
            'description' => 'whatever',
            'loanProduct' => 'Consumer Asset',
            'assetType' => AssetType::MotorVehicle->value,
            'saleType' => SaleType::dealer()->value,
            'assetCondition' => Condition::new()->value,
            'purchasePrice' => 10000,
            'amountRequired' => 10000,
            'deposit' => 0,
            'vehicleYear' => '2022',
            'tradeInValue' => 0,
            'payoutAmount' => 0,
            'termRequested' => TermRequested::TERM_12_MONTHS->value,
            'balloonRequested' => 0,
            'employmentStatus' => EmploymentJobStatus::fullTime()->value,
            'residentialStatus' => ResidentialSituation::boarder()->value,
            'previouslyBankrupt' => false,
            'propertyOwner' => false,
            'creditStatus' => CreditStatus::noInfringements()->value,
            'brokerageAmount' => 54000,
            'brokerageMethod' => '%',
        ], $this->authenticateAs($user))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())->toMatchSnapshot());

    expect($result->json()['name'])->toBe('Basil Fawlty');
    expect($quote->refresh()->asset_broker)->toBe($expected);

    Lottery::determineResultsNormally();
})->with('assetBrokerProvider');

it('returns a quote without a previous employment term', function () {
    Lottery::alwaysWin();

    config(['features.quotes.fetch_from_lightning' => true]);

    $this->mockGuzzle([
        new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
        new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
    ]);

    $user = $this->resolveActor('user');

    $user->userSetting->update([
        'can_select_quote' => 1,
    ]);

    $quote = QuoteSetting::factory()->forJetski()->create([
        'user_id' => $user->id,
        'term_current_employment' => null,
        'term_previous_employment' => null,
        'template' => 1,
    ]);

    $this
        ->getJson(route('api.v2.quotes.show', $quote->id), $this->authenticateAs($user))
        ->assertOk();

    Lottery::determineResultsNormally();
});

it('returns a quote with less than 3 years employment history', function () {
    Lottery::alwaysWin();

    config(['features.quotes.fetch_from_lightning' => true]);

    $this->mockGuzzle([
        new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
        new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
    ]);

    $user = $this->resolveActor('user');

    $user->userSetting->update([
        'can_select_quote' => 1,
    ]);

    $quote = QuoteSetting::factory()->forJetski()->create([
        'user_id' => $user->id,
        'term_current_employment' => Date::now()->subMonth()->format('Y-m-d'),
        'term_previous_employment' => null,
        'template' => 1,
    ]);

    $this
        ->getJson(route('api.v2.quotes.show', $quote->id), $this->authenticateAs($user))
        ->assertOk();

    Lottery::determineResultsNormally();
});

it('returns a quote with 0 years employment history', function () {
    Lottery::alwaysWin();

    config(['features.quotes.fetch_from_lightning' => true]);

    $this->mockGuzzle([
        new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
        new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-no-employment-history', false)),
    ]);

    $user = $this->resolveActor('user');

    $user->userSetting->update([
        'can_select_quote' => 1,
    ]);

    $quote = QuoteSetting::factory()->forJetski()->create([
        'user_id' => $user->id,
        'term_current_employment' => Date::now()->format('Y-m-d'),
        'term_previous_employment' => null,
        'template' => 1,
    ]);

    $response = $this
        ->getJson(route('api.v2.quotes.show', $quote->id), $this->authenticateAs($user))
        ->assertOk();

    expect(count($response->json('results')))->toBe(11);

    Lottery::determineResultsNormally();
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
            'balloonRequested' => -100,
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
            'balloonRequested',
            'employmentStatus',
            'residentialStatus',
            'previouslyBankrupt',
            'propertyOwner',
            'creditStatus',
        ],
    ];
});

dataset('assetBrokerProvider', function () {
    return [
        'Yes' => [1, 'Yes'],
        'No' => [0, 'No'],
    ];
});
