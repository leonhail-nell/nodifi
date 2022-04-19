<?php

namespace Tests\Feature\Quotes;

use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Testing\TestResponse;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

class LenderQuoteTest extends TenantedTestCase
{
    use MocksGuzzle;

    /**
     * @test
     * @dataProvider lenderProvider
     */
    public function it_runs_a_quote(string $lender, string $response, array $assertions)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();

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
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->tap(function (TestResponse $response) use ($lender, $assertions) {
                // As the lender quote data that comes from our integrations is double-encoded
                // we need to manually decode it, then assert against the returned dataset.
                $json = data_get(
                    json_decode($response->json('included.0.attributes.results')),
                    "lenders.{$lender}.actual-payment"
                );

                foreach ($assertions as $key => $value) {
                    $this->assertSame($value, data_get($json, $key));
                }
            })
            ->assertOk();
    }

    public function lenderProvider()
    {
        yield 'Society One' => ['api-personal-society-one', 'society-one-response-consumer-individual', [
            'base-rate' => 0,
            'customer-rate' => 11.99,
            'term-in-months' => 36,
            'monthly-payment' => 897.22,
            'bank-fees' => 0,
            'broker-fee' => 300,
            'naf' => 32300,
            'account-fee' => 0,
        ]];

        yield 'Now Finance' => ['api-personal-now-finance', 'now-finance-response-consumer-individual', [
            'base-rate' => 0,
            'customer-rate' => 11.99,
            'term-in-months' => 36,
            'monthly-payment' => 934.7216666666667,
            'bank-fees' => 0,
            'broker-fee' => '1650.00',
            'naf' => '33650.00',
            'account-fee' => 0,
        ]];
    }

    public function assertLender(string $lender, object $lenders, string $key, $value)
    {
        $this->assertSame($value, data_get($lenders, "{$lender}.actual-payment.{$key}"));
    }
}
