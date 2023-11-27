<?php

namespace Tests\Feature\Api\Contracts\Services;

use GuzzleHttp\Psr7\Response;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

class QuoteServiceTest extends TenantedTestCase
{
    use MocksGuzzle;

    /** @test */
    public function it_runs_a_quote(): void
    {
        $this->mockGuzzle([
            new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
            new Response(200, [], json_encode([
                'id' => 1,
                'type' => 'quotes',
                'attributes' => [
                    'lenders' => [],
                    'output' => [
                        'first-mac' => [
                            'name' => 'FirstMac',
                            'logo-class' => 'lender-logo-first-mac',
                            'supporting-docs' => [
                                'Pleasecheckwithlender.',
                            ],
                            'quotable' => 'Yes',
                            'actual-payment' => [
                                'base-rate' => 5.17,
                                'customer-rate' => 7.17,
                                'term-in-months' => '60',
                                'monthly-payment' => 714.64,
                                'commission-inc-gst' => 2042.5,
                                'bank-fees' => 400,
                                'broker-fee' => 990,
                                'naf' => 35945,
                                'balloon' => 0,
                                'account-fee' => 0,
                                'comparison-rate' => 7.17,
                            ],
                            'base-rate-payment' => [
                                'base-rate' => 5.17,
                                'customer-rate' => 5.17,
                                'term-in-months' => '60',
                                'monthly-payment' => 681.13,
                                'commission-inc-gst' => 0,
                                'bank-fees' => 400,
                                'broker-fee' => 990,
                                'naf' => 35945,
                                'balloon' => 0,
                                'account-fee' => 0,
                                'comparison-rate' => 5.17,
                            ],
                            'max-rate-payment' => [
                                'base-rate' => 5.17,
                                'customer-rate' => 7.17,
                                'term-in-months' => '60',
                                'monthly-payment' => 714.64,
                                'commission-inc-gst' => 2042.5,
                                'bank-fees' => 400,
                                'broker-fee' => 990,
                                'naf' => 35945,
                                'balloon' => 0,
                                'account-fee' => 0,
                                'comparison-rate' => 7.17,
                            ],
                            'variables' => [
                                'ppsr' => 0,
                                'monthly-account-fee' => 0,
                                'setup-risk-fee' => 400,
                            ],
                            'model' => [
                                'inputs' => [
                                    'quote-type' => '',
                                    'loan-product' => 'ConsumerAsset',
                                    'amount-required' => '34555',
                                    'term-requested' => '60',
                                    'balloon-requested' => '0',
                                    'payment-terms' => 'InArrears',
                                    'residential-status' => 'Mortgage',
                                    'employment-type' => 'FullTime',
                                    'credit-history' => 'NoInfringements',
                                    'business-income-verification-method' => 'FullDocumentation',
                                    'credit-score-range' => '0',
                                    'asset-type' => 'MotorVehicle',
                                    'sub-asset-type' => '',
                                    'vendor-type' => 'Dealer',
                                    'vehicle-condition' => 'New',
                                    'vehicle-year' => '2021',
                                    'nvic' => '',
                                    'trade-low' => '',
                                    'trade-value' => '0',
                                    'retail-value' => '',
                                    'dealer-retail' => '',
                                    'vehicle-make' => '',
                                    'vehicle-model' => '',
                                    'vehicle-variant' => '',
                                    'vehicle-series' => '',
                                    'vehicle-transmission' => '',
                                    'vehicle-fuel-type' => '',
                                    'vehicle-body-type' => '',
                                    'vehicle-glasses-description' => '',
                                    'vehicle-doors' => '',
                                    'vehicle-gross-mass' => '',
                                    'vehicle-rrp' => '',
                                    'guid' => '',
                                    'quote-id' => '',
                                    'page' => '',
                                    'requested-broker-fee' => '2500',
                                    'requested-writing-rate' => '30',
                                    'customer-discount-rate' => '0',
                                    'term-current-employment' => '66',
                                    'previous-bankrupt' => 'No',
                                    'abn-registered-term' => '0',
                                    'gst-registered-term' => '0',
                                    'gap-between-jobs' => '0',
                                    'deposit' => '0',
                                    'vehicle-purchase-price' => '34555',
                                    'payout-amount' => '0',
                                    'trade-in-amount' => '0',
                                    'term-previous-employment' => '0',
                                    'term-current-residential' => '77',
                                    'term-previous-residential' => '0',
                                    'client-age' => '31',
                                    'date-of-birth' => '1990-12-12',
                                    'use-defaults' => 'No',
                                    'token' => 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczpcL1wvZGV2LWxpZ2h0bmluZy1wbGF0Zm9ybS5jb20uYXVcL2FwaVwvbG9naW4iLCJpYXQiOjE2MjE4MjQyMTMsImV4cCI6MTYyMTgyNzgxMywibmJmIjoxNjIxODI0MjEzLCJqdGkiOiJKc2tMcmpSSjd5T0JoYTUwIiwic3ViIjoxLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.y8ylrkqk1AxQixRb76RcHtYj3w77zVy0wnLjfoLK_dY',
                                ],
                            ],
                        ],
                    ],
                ],
            ])),
        ]);

        $this
            ->postJson(route('run-quote'), [], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonSchema('schemas/services/quote.json');
    }
}
