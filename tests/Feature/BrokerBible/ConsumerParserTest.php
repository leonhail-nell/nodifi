<?php

namespace Tests\Feature\BrokerBible;

use App\Jobs\ParseProductBible;
use App\Models\Central\Lender;
use App\Models\Central\LenderFacet;
use App\Nodifi\BrokerBible\Parser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TestCase;

/**
 * @group BrokerBible
 */
class ConsumerParserTest extends TestCase
{
    use MatchesSnapshots;
    use RefreshDatabase;

    protected $connectionsToTransact = [
        'central',
    ];

    /**
     * @test
     *
     * @dataProvider consumerSecuredLenderProvider
     */
    public function it_creates_lenders_from_the_consumer_secured_sheet(
        string $name,
        array $categories,
        array $assetTypes,
        string $logo
    ): void {
        App::make(ParseProductBible::class, [
            'path' => base_path('tests/fixtures/broker-bible/consumer-secured.csv'),
            'type' => Parser::CONSUMER_SECURED,
        ])->handle();

        $lender = Lender::with([
            'facets' => fn ($q) => $q->where('type', 'asset-types'),
        ])->firstWhere([
            'name' => $name,
            'logo' => $logo,
        ]);

        foreach ($categories as $assertion => $expected) {
            $this->assertSame($expected, $lender->{$assertion}());
        }

        $this->assertNotNull($lender->active_from);

        $this->assertNotEmpty($lender->facets);
        $this->assertSame(
            implode("\n", $assetTypes),
            $lender->facets->firstWhere('type', 'asset-types')->label
        );
    }

    /**
     * @test
     *
     * @dataProvider consumerUnsecuredLenderProvider
     */
    public function it_creates_lenders_from_the_consumer_unsecured_sheet(
        string $name,
        array $categories,
        string $logo
    ): void {
        App::make(ParseProductBible::class, [
            'path' => base_path('tests/fixtures/broker-bible/consumer-unsecured.csv'),
            'type' => Parser::CONSUMER_UNSECURED,
        ])->handle();

        $lender = Lender::with('facets')->firstWhere([
            'name' => $name,
            'logo' => $logo,
        ]);

        foreach ($categories as $assertion => $expected) {
            $this->assertSame($expected, $lender->{$assertion}());
        }

        $this->assertNotNull($lender->active_from);
        $this->assertEmpty($lender->facets->filter(fn ($value, $key) => $key === 'asset-types'));
        $this->assertNotEmpty($lender->facets->filter(fn ($value, $key) => $key !== 'asset-types'));
    }

    /** @test */
    public function it_creates_facets_from_the_consumer_secured_sheet(): void
    {
        App::make(ParseProductBible::class, [
            'path' => base_path('tests/fixtures/broker-bible/consumer-secured.csv'),
        ])->handle();

        $lender = Lender::with('facets')->firstWhere('name', 'AMMF');

        $this->assertNotEmpty($lender->facets);

        $this->assertMatchesJsonSnapshot(
            $lender
                ->facets
                ->map(fn (LenderFacet $facet) => [
                    $facet->applicant_type,
                    $facet->loan_type,
                    $facet->name,
                    $facet->type,
                    $facet->label,
                    $facet->summary,
                ])
                ->toArray()
        );
    }

    /** @test */
    public function it_creates_facets_from_the_consumer_unsecured_sheet(): void
    {
        App::make(ParseProductBible::class, [
            'path' => base_path('tests/fixtures/broker-bible/consumer-unsecured.csv'),
            'type' => Parser::CONSUMER_UNSECURED,
        ])->handle();

        $lender = Lender::with('facets')->firstWhere('name', 'Latitude');

        $this->assertNotEmpty($lender->facets);

        $this->assertMatchesJsonSnapshot(
            $lender
                ->facets
                ->map(fn (LenderFacet $facet) => [
                    $facet->applicant_type,
                    $facet->loan_type,
                    $facet->name,
                    $facet->type,
                    $facet->label,
                    $facet->summary,
                ])
                ->toArray()
        );
    }

    public function consumerSecuredLenderProvider(): iterable
    {
        yield 'AMMF' => [
            'AMMF',
            ['isPrime' => true, 'isMidPrime' => false, 'isSubPrime' => false],
            ['Other Vehicles', 'Watercraft'],
            'lender-logo-ammf',
        ];

        yield 'Liberty' => [
            'Liberty',
            ['isPrime' => true, 'isMidPrime' => true, 'isSubPrime' => true],
            ['Cars', 'Other Vehicles'],
            'lender-logo-liberty',
        ];

        yield 'Finance One' => [
            'Finance 1',
            ['isPrime' => false, 'isMidPrime' => false, 'isSubPrime' => true],
            ['Cars', 'Other Vehicles'],
            'lender-logo-finance1',
        ];
    }

    public function consumerUnsecuredLenderProvider(): iterable
    {
        yield 'Latitude' => [
            'Latitude',
            ['isPrime' => true, 'isMidPrime' => false, 'isSubPrime' => false],
            'lender-logo-latitude',
        ];

        yield 'Gedda' => [
            'Gedda',
            ['isPrime' => false, 'isMidPrime' => false, 'isSubPrime' => true],
            'lender-logo-gedda',
        ];
    }
}
