<?php

namespace Tests\Feature\BrokerBible;

use App\Jobs\ParseProductBible;
use App\Models\Central\Lender;
use App\Models\Central\LenderFacet;
use App\Nodifi\BrokerBible\DocumentConfig;
use App\Nodifi\BrokerBible\Enums\Category;
use App\Nodifi\BrokerBible\Enums\Industry;
use App\Nodifi\BrokerBible\Parser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TestCase;

/**
 * @group BrokerBible
 */
class CommercialFacilityParserTest extends TestCase
{
    use MatchesSnapshots;
    use RefreshDatabase;

    protected $connectionsToTransact = [
        'central',
    ];

    /**
     * @test
     *
     * @dataProvider commercialFacilityLenderProvider
     */
    public function it_creates_lenders_from_the_commercial_facilities_sheet(string $name, string $logo)
    {
        App::make(ParseProductBible::class, [
            'config' => new DocumentConfig(
                documentId: 'abc123',
                sheetId: '1234',
                type: Parser::COMMERCIAL_FACILITY,
                path: base_path('tests/fixtures/broker-bible/commercial-facility-health-medical.csv'),
                category: Category::Health,
                industry: Industry::Medical
            ),
        ])->handle();

        $lender = Lender::with('facets')->firstWhere([
            'name' => $name,
            'logo' => $logo,
        ]);

        $this->assertNotNull($lender->active_from);

        $this->assertNotEmpty($lender->facets);
    }

    /** @test */
    public function it_creates_facets_from_the_commercial_facilities_sheet()
    {
        App::make(ParseProductBible::class, [
            'config' => new DocumentConfig(
                documentId: 'abc123',
                sheetId: '1234',
                type: Parser::COMMERCIAL_FACILITY,
                path: base_path('tests/fixtures/broker-bible/commercial-facility-health-medical.csv'),
                category: Category::Health,
                industry: Industry::Medical
            ),
        ])->handle();

        $lender = Lender::with('facets')->firstWhere('name', 'NAB');

        $this->assertTrue(in_array(Category::Health->name, $lender->categories['classification']));
        $this->assertTrue(in_array(Industry::Medical->name, $lender->categories['industry']));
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

    public function commercialFacilityLenderProvider(): iterable
    {
        yield 'NAB' => [
            'NAB',
            'lender-logo-nab',
        ];

        yield 'MedFin' => [
            'MedFin',
            'lender-logo-medfin',
        ];

        yield 'Westpac' => [
            'Westpac',
            'lender-logo-westpac',
        ];
    }
}
