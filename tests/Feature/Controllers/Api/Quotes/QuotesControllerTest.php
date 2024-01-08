<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Quotes;

use App\Enums\Quote\AssetType;
use App\Enums\Quote\TermRequested;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\MocksGuzzle;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

/**
 * @group Quotes
 */
class QuotesControllerTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use MocksGuzzle;
    use MocksSnowflakes;

    protected function setUp(): void
    {
        $this->travelTo('2020-01-01');

        parent::setUp();
    }

    /** @test */
    public function it_lists_quotes(): void
    {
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
    }

    /** @test */
    public function it_can_run_quote(): void
    {
        $this->mockGuzzle([
            new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
            new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
        ]);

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
    }

    /** @test */
    public function it_can_store_quote_setting(): void
    {
        $this->mockGuzzle([
            new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
            new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
        ]);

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
                ],
                $this->authenticateAs($user))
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
    }

    /** @test */
    public function it_returns_quote_setting(): void
    {
        $user = $this->resolveActor('user');

        $quote = QuoteSetting::factory()->withQuote()->forJetski()->create(['id' => 1, 'user_id' => $user->id]);

        $this
            ->getJson(route('api.v2.quotes.show', $quote->id), $this->authenticateAs($user))
            ->assertOk()
            ->tap(fn ($response) => $this->assertMatchesJsonSnapshot($response->json()));
    }

    /** @test */
    public function it_returns_403_for_quote_setting(): void
    {
        $quote = QuoteSetting::factory()->withQuote()->forJetski()->create(['id' => 1, 'user_id' => 1]);

        $this
            ->getJson(route('api.v2.quotes.show', $quote->id), $this->authenticateAs($this->resolveActor('user')))
            ->assertForbidden();
    }

    /** @test */
    public function it_returns_403_when_editing_quote_setting(): void
    {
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
            ], $this->authenticateAs($this->resolveActor('user')))
            ->assertForbidden();

        $this->assertEquals("Gary's quote for a Jetski.", $quote->name);
    }

    /** @test */
    public function it_can_edit_quote_setting(): void
    {
        $this->mockGuzzle([
            new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
            new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
        ]);

        $user = $this->resolveActor('user');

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
            ], $this->authenticateAs($this->resolveActor('user')))
            ->assertOk()
            ->tap(fn ($response) => $this->assertMatchesJsonSnapshot($response->json()));

        $this->assertEquals('Basil Fawlty', $result->json()['name']);
    }

    /** @test */
    public function it_returns_403_when_deleting_quote_setting(): void
    {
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
    }

    /** @test */
    public function it_can_delete_quote_setting(): void
    {
        $user = $this->resolveActor('user');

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
    }

    /** @test */
    public function it_returns_403_when_generating_a_pdf(): void
    {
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
    }

    /** @test */
    public function it_can_generate_a_pdf(): void
    {
        Storage::fake();

        $user = $this->resolveActor('user');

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
    }
}
