<?php

namespace Tests\Feature\Quotes;

use GuzzleHttp\Psr7\Response;
use Tests\Concerns\FactoryHelpers;

class SocietyOneQuoteTest extends LenderQuoteTest
{
    /** @test */
    public function it_runs_a_quote()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();

        $this->mockGuzzle([
            new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
            new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
            new Response(200, [], $this->fixture('society-one-response-consumer-individual', false)),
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
                                'api-personal-society-one' => [
                                    'include' => 'Yes',
                                ],
                            ],
                        ],
                    ],
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();
        // We first need to solve the issue of double json-encoding the results data, which
        // means that it is being returned on this endpoint as a JSON string, not object.
        //->assertJsonFragment([
        //'base-rate' => 0,
        //'customer-rate' => 11.99,
        //'term-in-months' => 5 * 12,
        //'monthly-payment' => 219.91,
        //'bank-fees' => 0,
        //'broker-fee' => 300,
        //'naf' => 16100,
        //'account-fee' => 0,
        //]);

        // If we solve the above issue, we can naturally simplify the below.
        tap(json_decode($application->quote->results), function ($quote) {
            $this->assertObjectHasAttribute('api-personal-society-one', $quote->lenders);

            $this->assertLender('api-personal-society-one', $quote->lenders, 'base-rate', 0);
            $this->assertLender('api-personal-society-one', $quote->lenders, 'customer-rate', 11.99);
            $this->assertLender('api-personal-society-one', $quote->lenders, 'term-in-months', 5 * 12);
            $this->assertLender('api-personal-society-one', $quote->lenders, 'monthly-payment', 219.91);
            $this->assertLender('api-personal-society-one', $quote->lenders, 'broker-fee', 300);
            $this->assertLender('api-personal-society-one', $quote->lenders, 'naf', 16100);
        });
    }
}
