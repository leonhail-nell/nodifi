<?php

namespace Tests\Feature\Quotes;

use App\Enums\RequestHeader;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Income;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Lottery;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

/**
 * This test mocks known-good responses from lenders with whom we have an API
 * integration to ensure we're correctly processing their response data in
 * order to create corresponding quote records against our application.
 *
 * @link https://uat-partner-api.societyone.com.au/api-docs/index.html#/Broker/getRateEstimate Society One docs - getRateEstimate
 * @link https://documenter.getpostman.com/view/13117721/Tz5iB21u#73d24239-e973-4fea-bcaf-f7f6284c5999 Now Finance docs - getCustomerRate
 * @link https://api.ratesetter.com.au/integrationguide/personalLoan#/paths/~1FinanceQuote~1application~1quote/post Plent docs - FinanceQuote/application/quote
 */
#[Group('Lenders')]
class LenderQuoteTest extends TenantedTestCase
{
    use MocksGuzzle;

    public static function incomeProvider(): iterable
    {
        yield 'Unemployed - Centrelink' => [fn () => IncomeKind::childCareBenefit()];

        yield 'Unemployed - Investment' => [fn () => IncomeKind::otherInvestment()];

        yield 'Unemployed - Child Support' => [fn () => IncomeKind::childSupport()];

        yield 'Unemployed - Other Income' => [fn () => IncomeKind::otherIncome()];
    }

    public static function lenderProvider(): iterable
    {
        yield 'Money Place' => ['api-money-place', 'money-place-response-consumer-individual', [
            'base-rate' => 0,
            'customer-rate' => 8.74,
            'term-in-months' => 60,
            'monthly-payment' => 742.56,
            'bank-fees' => 0,
            'broker-fee' => 990,
            'naf' => 35990,
            'account-fee' => 0,
        ]];

        yield 'Society One' => ['api-personal-society-one', 'society-one-response-consumer-individual', [
            'base-rate' => 0,
            'customer-rate' => 11.99,
            'term-in-months' => 36,
            'monthly-payment' => 1943.98,
            'bank-fees' => 0,
            'broker-fee' => 300,
            'naf' => 32300,
            'account-fee' => 0,
        ]];

        yield 'Now Finance' => ['api-personal-now-finance', 'now-finance-response-consumer-individual', [
            'base-rate' => 0,
            'customer-rate' => 11.99,
            'term-in-months' => 36,
            'monthly-payment' => 934.72,
            'bank-fees' => 0,
            'broker-fee' => 1650,
            'naf' => 33650,
            'account-fee' => 0,
        ]];

        yield 'Plenti' => ['api-personal-plenti', 'plenti-response-consumer-individual', [
            'base-rate' => 11.99,
            'customer-rate' => 11.99,
            'term-in-months' => 36,
            'monthly-payment' => 917.33,
            'bank-fees' => 700,
            'broker-fee' => 0,
            'naf' => 32000,
            'account-fee' => 9,
        ]];
    }

    #[DataProvider('lenderProvider')]
    #[Test]
    public function it_runs_a_quote(string $lender, string $response, array $assertions): void
    {
        Lottery::alwaysWin();

        config(['features.quotes.fetch_from_lightning' => true]);

        Storage::fake();

        Saloon::fake([
            MockResponse::make($this->fixture($response), 200),
        ]);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()
            ->consumerIndividual()
            ->owned()
            ->has(LenderSubmission::factory()->active())
            ->create();

        if ($lender == 'api-money-place') {
            $application->loan()->update([
                'loan_type' => 'Unsecured',
                'requested_broker_fee' => 990,
            ]);

            $application->incomes()->first()->update([
                'net_income' => 36500,
            ]);

            /** @var \App\Models\Application\Asset $asset */
            $asset = $application->assets()->save(
                Asset::factory()->personalAccount()->make([
                    'asset_value' => 199000,
                ])
            );

            $asset->people()->attach($application->primaryApplicant());
            $asset->save();
        }

        $this->mockGuzzle([
            new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
            new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
            new Response(200, [], $this->fixture($response, false)),
        ]);

        $this->assertTrue($application->quote()->doesntExist());

        $this
            ->patchJson(route('api:v1:applications.update', [
                'record' => $application->getKey(),
                'run-quote' => '',
                'include' => 'quote',
            ]), [
                'data' => [
                    'type' => 'applications',
                    'id' => (string) $application->getKey(),
                    'attributes' => (object) [],
                ],
                'meta' => [
                    'service' => [
                        'data' => [
                            'lenders' => [
                                $lender => [
                                    'include' => 'Yes',
                                ],
                            ],
                        ],
                    ],
                ],
            ], array_merge($this->authenticateAs($this->resolveActor('admin'), 'secret'), [
                RequestHeader::RequestId->value => 'lender-test',
            ]))
            ->tap(function (TestResponse $response) use ($lender, $assertions) {
                // As the lender quote data that comes from our integrations is double-encoded
                // we need to manually decode it, then assert against the returned dataset.
                $json = data_get(
                    json_decode($response->json('included.0.attributes.results')),
                    "lenders.{$lender}"
                );

                $this->assertSame('Yes', data_get($json, 'quotable'));

                $actualPayment = data_get($json, 'actual-payment');

                foreach ($assertions as $key => $value) {
                    $this->assertSame($value, data_get($actualPayment, $key));
                }
            })
            ->assertOk();

        $this->assertNotEmpty(Storage::files("traces/{$application->guid}"));

        Lottery::determineResultsNormally();
    }

    public function assertLender(string $lender, object $lenders, string $key, $value)
    {
        $this->assertSame($value, data_get($lenders, "{$lender}.actual-payment.{$key}"));
    }

    #[Test]
    public function it_returns_complete_quotable_results(): void
    {
        Lottery::alwaysWin();

        config(['features.quotes.fetch_from_lightning' => true]);

        Saloon::fake([
            MockResponse::make($this->fixture('plenti-response-consumer-individual'), 200),
            MockResponse::make($this->fixture('society-one-response-consumer-individual'), 200),
            MockResponse::make($this->fixture('now-finance-response-consumer-individual'), 200),
        ]);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->consumerIndividual()->owned()->create();

        $this->mockGuzzle([
            new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
            new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
            new Response(200, [], $this->fixture('plenti-response-consumer-individual', false)),
            new Response(200, [], $this->fixture('society-one-response-consumer-individual', false)),
            new Response(200, [], $this->fixture('now-finance-response-consumer-individual', false)),
        ]);

        $this
            ->patchJson(route('api:v1:applications.update', [
                'record' => $application->getKey(),
                'run-quote' => '',
                'include' => 'quote',
            ]), [
                'data' => [
                    'type' => 'applications',
                    'id' => (string) $application->getKey(),
                    'attributes' => (object) [],
                ],
                'meta' => [
                    'service' => [
                        'data' => [
                            'lenders' => [
                                'api-personal-plenti' => [
                                    'include' => 'Yes',
                                ],
                                'api-personal-society-one' => [
                                    'include' => 'Yes',
                                ],
                                'api-personal-now-finance' => [
                                    'include' => 'Yes',
                                ],
                            ],
                        ],
                    ],
                ],
            ], array_merge($this->authenticateAs($this->resolveActor('admin'), 'secret'), [
                RequestHeader::RequestId->value => 'lender-test',
            ]))
            ->tap(function (TestResponse $response) {
                $lenders = data_get(
                    json_decode($response->json('included.0.attributes.results'), true),
                    'lenders'
                );

                $this->assertEquals(3, collect($lenders)->where('quotable', 'Yes')->count());
            })
            ->assertOk();

        Lottery::determineResultsNormally();
    }

    #[Test]
    public function its_not_quotable_when_the_result_is_no_offer_for_money_place(): void
    {
        Lottery::alwaysWin();

        config(['features.quotes.fetch_from_lightning' => true]);

        Saloon::fake([
            MockResponse::make($this->fixture('money-place-response-no-offer'), 200),
        ]);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->consumerIndividual()->owned()->create();

        $application->loan()->update([
            'loan_type' => 'Unsecured',
            'requested_broker_fee' => 990,
        ]);
        $application->incomes()->first()->update([
            'net_income' => 36500,
        ]);

        /** @var \App\Models\Application\Asset $asset */
        $asset = $application->assets()->save(
            Asset::factory()->personalAccount()->make([
                'asset_value' => 199000,
            ])
        );

        $asset->people()->attach($application->primaryApplicant());
        $asset->save();

        $application->primaryApplicant()->update([
            'comprehensive_credit_score' => 80,
        ]);

        $this->mockGuzzle([
            new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
            new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
            new Response(200, [], $this->fixture('money-place-response-no-offer', false)),
        ]);

        $this->assertTrue($application->quote()->doesntExist());

        $this
            ->patchJson(route('api:v1:applications.update', [
                'record' => $application->getKey(),
                'run-quote' => '',
                'include' => 'quote',
            ]), [
                'data' => [
                    'type' => 'applications',
                    'id' => (string) $application->getKey(),
                    'attributes' => (object) [],
                ],
                'meta' => [
                    'service' => [
                        'data' => [
                            'lenders' => [
                                'api-money-place' => [
                                    'include' => 'Yes',
                                ],
                            ],
                        ],
                    ],
                ],
            ], array_merge($this->authenticateAs($this->resolveActor('admin'), 'secret'), [
                RequestHeader::RequestId->value => 'lender-test',
            ]))
            ->tap(function (TestResponse $response) {
                $json = data_get(
                    json_decode($response->json('included.0.attributes.results')),
                    'lenders.api-money-place'
                );

                $this->assertSame('No', data_get($json, 'quotable'));
            })
            ->assertOk();

        Lottery::determineResultsNormally();
    }

    #[DataProvider('incomeProvider')]
    #[Test]
    public function its_not_quotable_when_applicant_is_unemployed_for_money_place(callable $kind): void
    {
        Lottery::alwaysWin();

        config(['features.quotes.fetch_from_lightning' => true]);

        Saloon::fake([
            MockResponse::make($this->fixture('money-place-response-no-offer'), 200),
        ]);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->consumerIndividual()->owned()->create();

        $application->loan()->update([
            'loan_type' => 'Unsecured',
            'requested_broker_fee' => 990,
        ]);
        $application->incomes()->delete();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->currentSelfEmployed()->create([
                'kind_id' => (string) $kind(),
                'employment_job_status' => 'Other Income',
                'net_income' => 36500,
                'net_monthly_amount' => '43000',
                'start_date' => '2016-08-01',
                'end_date' => null,
            ])
        );

        /** @var \App\Models\Application\Asset $asset */
        $asset = $application->assets()->save(
            Asset::factory()->personalAccount()->make([
                'asset_value' => 199000,
            ])
        );

        $asset->people()->attach($application->primaryApplicant());
        $asset->save();

        $this->mockGuzzle([
            new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
            new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
            new Response(200, [], $this->fixture('money-place-response-no-offer', false)),
        ]);

        $this->assertTrue($application->quote()->doesntExist());

        $this
            ->patchJson(route('api:v1:applications.update', [
                'record' => $application->getKey(),
                'run-quote' => '',
                'include' => 'quote',
            ]), [
                'data' => [
                    'type' => 'applications',
                    'id' => (string) $application->getKey(),
                    'attributes' => (object) [],
                ],
                'meta' => [
                    'service' => [
                        'data' => [
                            'lenders' => [
                                'api-money-place' => [
                                    'include' => 'Yes',
                                ],
                            ],
                        ],
                    ],
                ],
            ], array_merge($this->authenticateAs($this->resolveActor('admin'), 'secret'), [
                'X-Request-ID' => 'lender-test',
            ]))
            ->tap(function (TestResponse $response) {
                $json = data_get(
                    json_decode($response->json('included.0.attributes.results')),
                    'lenders.api-money-place'
                );

                $this->assertSame('No', data_get($json, 'quotable'));
            })
            ->assertOk();

        Lottery::determineResultsNormally();
    }
}
