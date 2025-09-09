<?php

declare(strict_types=1);

namespace Tests\Feature\Quotes;

use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Lottery;
use Psr\Http\Message\RequestInterface;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;
use function Pest\Laravel\withoutExceptionHandling;

uses(
    TenantedTestCase::class,
    HasPayloads::class,
    MocksGuzzle::class
)->group('Quotes');

describe('Quote proxy payloads', function () {
    it('the v2 quote endpoint generates the same payload to the proxy as the v1 quote endpoint', function (array $payload, string $expectedQuotePayload) {
        config(['features.quotes.fetch_from_lightning' => false]);

        Date::setTestNow('2024-02-07');

        withoutExceptionHandling();

        $this->mockGuzzle(
            responses: [
                new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
                new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
            ],
            middleware: [
                Middleware::tap(before: function (RequestInterface $request) use ($expectedQuotePayload) {
                    if ($request->getUri()->getPath() === '/v1/quotes/run') {
                        parse_str((string) $request->getBody(), $payload);

                        // Asserts that the thing we sent to the quote api is the payload we know
                        // returns correct results.
                        expect($payload)->toEqual($this->fixture($expectedQuotePayload));
                    }
                }),
            ]
        );

        postJson(
            route('api.v2.quotes.run'),
            $payload,
            $this->authenticateAs($this->resolveActor('admin'))
        )->assertOk();

        Lottery::determineResultsNormally();
    })->with('proxyPayloadProvider');

    dataset('proxyPayloadProvider', function () {
        yield 'consumer asset with unknown motor vehicle' => [
            [
                'id' => '145641855105101824',
                'name' => 'Haydns Quote',
                'description' => '',
                'loanProduct' => 'Consumer Asset',
                'assetType' => 'Motor Vehicle',
                'subAssetType' => '',
                'saleType' => 'Dealer',
                'assetCondition' => 'New',
                'nvic' => '',
                'assetYear' => '2023',
                'purchasePrice' => 18000,
                'deposit' => 2000,
                'tradeInValue' => 0,
                'payoutAmount' => 0,
                'amountRequired' => 18000,
                'balloonRequested' => 2000,
                'termRequested' => '72',
                'dateOfBirth' => '1989-12-31',
                'employmentStatus' => 'Full-Time',
                'termCurrentEmployment' => '2024-02-06',
                'residentialStatus' => 'Mortgage - Owner Occupied',
                'termCurrentResidential' => '2024-02-06',
                'propertyOwner' => true,
                'creditStatus' => 'No Infringements',
                'previouslyBankrupt' => false,
                'requestedBrokerFee' => '2000',
                'customerDiscountRate' => '2',
                'template' => false,
            ],
            'quote-proxy-payloads/consumer-asset-with-unknown-motor-vehicle',
        ];

        yield 'consumer asset with known motor vehicle' => [
            [
                'name' => 'Consumer asset motor vehicle',
                'description' => '',
                'loanProduct' => 'Consumer Asset',
                'assetType' => 'Motor Vehicle',
                'subAssetType' => '',
                'saleType' => 'Dealer',
                'assetCondition' => 'New',
                'assetNvic' => '0CO023',
                'assetRetailValue' => '44400',
                'assetDealerValue' => '46490',
                'assetYear' => '2023',
                'purchasePrice' => 47000,
                'deposit' => 10000,
                'tradeInValue' => 0,
                'payoutAmount' => 0,
                'amountRequired' => 37000,
                'balloonRequested' => 0,
                'termRequested' => '84',
                'dateOfBirth' => '1994-05-24',
                'employmentStatus' => 'Full-Time',
                'residentialStatus' => 'Renter - Agent',
                'propertyOwner' => true,
                'creditStatus' => 'No Infringements',
                'previouslyBankrupt' => false,
                'creditScore' => '900',
                'requestedBrokerFee' => '0',
                'customerDiscountRate' => '0',
                'template' => false,
            ],
            'quote-proxy-payloads/consumer-asset-with-known-motor-vehicle',
        ];

        yield 'commercial asset with known motor vehicle' => [
            [
                'id' => '876292046461841408',
                'name' => 'Commercial asset motor vehicle',
                'description' => '',
                'loanProduct' => 'Commercial Asset',
                'assetType' => 'Motor Vehicle',
                'subAssetType' => '',
                'saleType' => 'Dealer',
                'assetCondition' => 'New',
                'assetNvic' => '0DM724',
                'assetRetailValue' => '8',
                'assetDealerValue' => '70090',
                'assetYear' => '2024',
                'businessIncomeVerificationMethod' => 'Full Documentation',
                'abnRegisteredTerm' => '2019-01-01',
                'gstRegisteredTerm' => '2019-01-01',
                'purchasePrice' => 75000,
                'deposit' => 0,
                'tradeInValue' => 0,
                'payoutAmount' => 0,
                'amountRequired' => 75000,
                'balloonRequested' => 15000,
                'termRequested' => '60',
                'isGstRegistered' => true,
                'brokerageMethod' => 'preferredRate',
                'paymentTerms' => 'In Arrears',
                'employmentStatus' => 'Self-Employed - Sole-Trader',
                'residentialStatus' => 'Mortgage - Owner Occupied',
                'propertyOwner' => true,
                'creditStatus' => 'No Infringements',
                'previouslyBankrupt' => false,
                'creditScore' => '890',
                'requestedBrokerFee' => '500',
                'preferredRate' => '1.9',
                'brokerageAmount' => 0,
                'customerDiscountRate' => '0',
                'template' => false,
            ],
            'quote-proxy-payloads/commercial-asset-with-known-motor-vehicle',
        ];
    });
});
