<?php

namespace Tests\Feature;

use App\Jobs\ParseProductBible;
use App\Models\Central\Lender;
use App\Models\Central\LenderFacet;
use App\Nodifi\BrokerBible\Parser;
use Google\Client;
use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Mockery\MockInterface;
use Tests\Concerns\MocksGuzzle;
use Tests\TestCase;

class SynchroniseProductBibleTest extends TestCase
{
    use MocksGuzzle;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services' => [
                'google' => [
                    'client_id' => 'broker-bible-id',
                    'client_secret' => 'broker-bible-secret',
                    'refresh_token' => 'broker-bible-refresh-token',
                ],
            ],
        ]);
    }

    protected function tearDown(): void
    {
        Lender::query()->delete();
        LenderFacet::query()->delete();

        parent::tearDown();
    }

    /** @test */
    public function it_requires_a_document_id(): void
    {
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
            ->assertExitCode(1)
            ->expectsOutput('The document id field is required.');
    }

    /** @test */
    public function it_requires_the_sheet_id(): void
    {
        config([
            'google.product_bible' => [
                'document_id' => 'the-document-id',

                'sheets' => [
                    [
                        'id' => null,
                        'type' => 'invalid',
                    ],
                ],
            ],
        ]);

        $this
            ->artisan('sync:product-bible')
            ->assertExitCode(1)
            ->expectsOutput('The sheets.0.id field is required.');
    }

    /** @test */
    public function it_requires_the_sheet_id_is_an_integer(): void
    {
        config([
            'google.product_bible' => [
                'document_id' => 'the-document-id',

                'sheets' => [
                    [
                        'id' => 'hsdf',
                        'type' => 'invalid',
                    ],
                ],
            ],
        ]);

        $this
            ->artisan('sync:product-bible')
            ->assertExitCode(1)
            ->expectsOutput('The sheets.0.id must be an integer.');
    }

    /** @test */
    public function it_requires_the_sheet_type_is_valid(): void
    {
        config([
            'google.product_bible' => [
                'document_id' => 'the-document-id',

                'sheets' => [
                    [
                        'id' => 123,
                        'type' => 'invalid',
                    ],
                ],
            ],
        ]);

        $this
            ->artisan('sync:product-bible')
            ->assertExitCode(1)
            ->expectsOutput('The selected sheets.0.type is invalid.');
    }

    /** @test */
    public function it_does_not_clear_old_lenders_when_syncing(): void
    {
        Storage::fake();

        $this->mockGoogleClient();

        $this->mockGuzzle([
            new Response(200, [], json_encode(['sheet_id' => 1234])),
        ]);

        config([
            'google.product_bible' => [
                'document_id' => 123,
                'sheets' => [
                    [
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

        // 0 lenders because the mocked response is not a valid CSV
        $this->assertSame(10, Lender::count());
        $this->assertSame(0, LenderFacet::count());

        // The file should be deleted once sync is complete
        Storage::assertMissing('bible-consumer-secured.csv');
    }

    /** @test */
    public function it_clears_old_lenders_only_when_there_are_new_lenders_to_fetch(): void
    {
        $this->mockGoogleClient();

        Lender::factory()->count(10)->withFacets()->create();

        config([
            'google.product_bible' => [
                'document_id' => 123,
                'sheets' => [],
            ],
        ]);

        $this
            ->artisan('sync:product-bible')
            ->assertExitCode(0);

        $this->assertSame(10, Lender::count());
        $this->assertSame(10, LenderFacet::count());
    }

    /** @test */
    public function it_fetches_the_source_spreadsheets(): void
    {
        Storage::fake();
        Bus::fake();

        $this->mockGoogleClient();

        $this->mockGuzzle([
            new Response(200, [], json_encode(['sheet_id' => 1234])),
        ]);

        config([
            'google.product_bible' => [
                'document_id' => 123,
                'sheets' => [
                    [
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
    }

    /** @test */
    public function it_handles_no_sheets_configured(): void
    {
        Bus::fake();

        $this->mockGoogleClient();

        config([
            'google.product_bible' => [
                'document_id' => 123,
            ],
        ]);

        $this
            ->artisan('sync:product-bible')
            ->assertExitCode(0);

        Bus::assertNotDispatched(ParseProductBible::class);
    }

    private function mockGoogleClient()
    {
        $this->app->instance(Client::class, Mockery::mock(Client::class, function (MockInterface $mock) {
            $mock->expects('getAccessToken')->once()->andReturns([
                'access_token' => 'abc123',
            ]);
        }));
    }
}
