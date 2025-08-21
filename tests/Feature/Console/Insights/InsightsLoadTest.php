<?php

declare(strict_types=1);

use App\Models\Application\InsightsKnowledgeBaseChange;
use App\Nodifi\BrokerBible\Parser;
use Google\Client;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Sleep;
use Mockery\MockInterface;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, MocksGuzzle::class);

beforeEach(function () {
    config([
        'services' => [
            'google' => [
                'client_id' => 'insights-id',
                'client_secret' => 'insights-secret',
                'refresh_token' => 'insights-refresh-token',
            ],
        ],
    ]);
});

it('loads data from the product bible', function () {
    Storage::fake();
    Sleep::fake();

    app()->instance(Client::class, Mockery::mock(Client::class, function (MockInterface $mock) {
        $mock->expects('getAccessToken')->andReturns([
            'access_token' => 'mocked-access-token',
        ]);
    }));

    $consumerSecured = file_get_contents(base_path('tests/fixtures/broker-bible/consumer-secured.csv'));

    $this->mockGuzzle([
        new Response(200, [], $consumerSecured),
    ]);

    config([
        'google.product_bible' => [
            'sheets' => [
                [
                    'document_id' => '123',
                    'id' => 123,
                    'type' => Parser::CONSUMER_SECURED,
                ],
            ],
        ],
    ]);

    expect(InsightsKnowledgeBaseChange::count())->toBe(0);

    $this
        ->artisan('insights:load')
        ->assertExitCode(0);

    expect(InsightsKnowledgeBaseChange::count())->toBe(112);
});
