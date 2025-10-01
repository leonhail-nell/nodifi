<?php

declare(strict_types=1);

use App\Jobs\ParseProductBible;
use App\Models\Knowledge\Lender;
use App\Models\Knowledge\LenderFacet;
use App\Nodifi\BrokerBible\Parser;
use Google\Client;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Sleep;
use Mockery\MockInterface;
use Tests\Concerns\MocksGuzzle;
use Tests\Concerns\ResolvesTestingActors;
use Tests\KnowledgeTestCase;

uses(
    KnowledgeTestCase::class,
    MocksGuzzle::class,
    ResolvesTestingActors::class,
)->group('Knowledge');

beforeEach(function () {
    config([
        'services' => [
            'google' => [
                'client_id' => 'broker-bible-id',
                'client_secret' => 'broker-bible-secret',
                'refresh_token' => 'broker-bible-refresh-token',
            ],
        ],
    ]);
});

it('requires a document id', function () {
    config([
        'google.product_bible' => [
            'document_id' => null,
            'sheets' => [
                [
                    'id' => 123456,
                    'type' => Parser::CONSUMER_SECURED,
                ],
            ],
        ],
    ]);

    $this
        ->artisan('sync:product-bible')
        ->assertFailed()
        ->expectsOutput('The sheets.0.document_id field is required.');
});

it('requires the sheet id', function () {
    config([
        'google.product_bible' => [
            'sheets' => [
                [
                    'document_id' => 'the-document-id',
                    'id' => null,
                    'type' => 'invalid',
                ],
            ],
        ],
    ]);

    $this
        ->artisan('sync:product-bible')
        ->assertFailed()
        ->expectsOutput('The sheets.0.id field is required. (and 1 more error)');
});

it('requires the sheet id is an integer', function () {
    config([
        'google.product_bible' => [
            'sheets' => [
                [
                    'document_id' => 'the-document-id',
                    'id' => 'hsdf',
                    'type' => Parser::CONSUMER_SECURED,
                ],
            ],
        ],
    ]);

    $this
        ->artisan('sync:product-bible')
        ->assertFailed()
        ->expectsOutput('The sheets.0.id field must be an integer.');
});

it('requires the sheet type is valid', function () {
    config([
        'google.product_bible' => [
            'sheets' => [
                [
                    'document_id' => 'the-document-id',
                    'id' => 123,
                    'type' => 'invalid',
                ],
            ],
        ],
    ]);

    $this
        ->artisan('sync:product-bible')
        ->assertFailed()
        ->expectsOutput('The selected sheets.0.type is invalid.');
});

it('does not clear old lenders when syncing', function () {
    Storage::fake();

    mockGoogleClient();

    $this->mockGuzzle([
        new Response(200, [], json_encode(['sheet_id' => 1234])),
    ]);

    config([
        'google.product_bible' => [
            'sheets' => [
                [
                    'document_id' => 123,
                    'id' => 123,
                    'type' => Parser::CONSUMER_SECURED,
                ],
            ],
        ],
    ]);

    Lender::factory()->count(10)->withFacets()->create();

    $this
        ->artisan('sync:product-bible')
        ->assertExitCode(0);

    // 0 additional lenders because the mocked response is not a valid CSV
    $this->assertSame(15, Lender::count());
    $this->assertSame(0, LenderFacet::count());

    // The file should be deleted once sync is complete
    Storage::assertMissing('bible-consumer-secured.csv');
});

it('clears old lenders only when there are new lenders to fetch', function () {
    mockGoogleClient();

    Lender::factory()->count(10)->withFacets()->create();

    config([
        'google.product_bible' => [
            'sheets' => [],
        ],
    ]);

    $this
        ->artisan('sync:product-bible')
        ->assertExitCode(0);

    $this->assertSame(15, Lender::count());
    $this->assertSame(10, LenderFacet::count());
});

it('fetches the source spreadsheets', function () {
    Storage::fake();
    Bus::fake();

    mockGoogleClient();

    $this->mockGuzzle([
        new Response(200, [], json_encode(['sheet_id' => 1234])),
    ]);

    config([
        'google.product_bible' => [
            'sheets' => [
                [
                    'document_id' => 123,
                    'id' => 1234,
                    'type' => Parser::CONSUMER_SECURED,
                ],
            ],
        ],
    ]);

    $this
        ->artisan('sync:product-bible')
        ->assertExitCode(0);

    Storage::assertMissing('bible-consumer-secured.csv');

    Bus::assertDispatchedTimes(ParseProductBible::class, 1);
});

it('handles no sheets configured', function () {
    Bus::fake();

    mockGoogleClient();

    config([
        'google.product_bible' => [],
    ]);

    $this
        ->artisan('sync:product-bible')
        ->assertExitCode(0);

    Bus::assertNotDispatched(ParseProductBible::class);
});

it('does not download settlement guides', function () {
    Storage::fake();
    Bus::fake();

    mockGoogleClient();

    $this->mockGuzzle([
        new Response(200, [], json_encode(['sheet_id' => 1234])),
    ]);

    config([
        'google.product_bible' => [
            'sheets' => [
                [
                    'document_id' => 123,
                    'id' => 1234,
                    'type' => Parser::CONSUMER_SECURED,
                ],
                [
                    'document_id' => 123,
                    'id' => 4321,
                    'type' => Parser::SETTLEMENT_GUIDES,
                ],
            ],
        ],
    ]);

    $this
        ->artisan('sync:product-bible')
        ->assertExitCode(0);

    Bus::assertDispatchedTimes(ParseProductBible::class, 1);
});

function mockGoogleClient()
{
    app()->instance(Client::class, Mockery::mock(Client::class, function (MockInterface $mock) {
        $mock->expects('getAccessToken')->once()->andReturns([
            'access_token' => 'abc123',
        ]);

        Sleep::fake();
    }));
}
