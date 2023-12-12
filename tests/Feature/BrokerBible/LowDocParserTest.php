<?php

namespace Tests\Feature\BrokerBible;

use App\Jobs\ParseProductBible;
use App\Models\Central\Lender;
use App\Models\Central\LenderFacet;
use App\Nodifi\BrokerBible\DocumentConfig;
use App\Nodifi\BrokerBible\Parser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TestCase;

/**
 * @group BrokerBible
 */
class LowDocParserTest extends TestCase
{
    use MatchesSnapshots;
    use RefreshDatabase;

    protected $connectionsToTransact = [
        'central',
    ];

    /**
     * @test
     *
     * @dataProvider commercialLowDocProvider
     */
    public function it_creates_lenders_from_the_commercial_low_doc_sheet(
        string $name,
        string $docType,
        string $logo
    ): void {
        (new ParseProductBible(new DocumentConfig(
            documentId: 'abc123',
            sheetId: '1234',
            type: Parser::COMMERCIAL_LOW_DOC,
            path: base_path('tests/fixtures/broker-bible/commercial-low-doc.csv'),
        )))->handle();

        $lender = Lender::with('facets')->firstWhere([
            'name' => $name,
            'logo' => $logo,
        ]);

        $this->assertNotNull($lender->active_from);

        // There are 11 facets in the commercial-low-doc fixture
        $this->assertSame(11, $lender->facets->where('loan_type', $docType)->count());
    }

    /** @test */
    public function it_creates_facets_from_the_commercial_low_doc_sheet(): void
    {
        (new ParseProductBible(new DocumentConfig(
            documentId: 'abc123',
            sheetId: '1234',
            type: Parser::COMMERCIAL_LOW_DOC,
            path: base_path('tests/fixtures/broker-bible/commercial-low-doc.csv'),
        )))->handle();

        $lender = Lender::with('facets')->firstWhere('name', 'Angle');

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

        // Low Doc is not a loan type, so we shouldn't set it on the lender
        $this->assertEmpty($lender->fresh()->loan_types);
    }

    /** @test */
    public function it_handles_the_same_lender_with_different_low_doc_requirements(): void
    {
        (new ParseProductBible(new DocumentConfig(
            documentId: 'abc123',
            sheetId: '1234',
            type: Parser::COMMERCIAL_LOW_DOC,
            path: base_path('tests/fixtures/broker-bible/commercial-low-doc-duplicates.csv'),
        )))->handle();

        $this->assertSame(1, Lender::where('name', 'RESIMAC')->count());

        $this->assertSame(11, Lender::where('name', 'RESIMAC')->withCount([
            'facets' => fn ($q) => $q->forAppendices('Low Doc'),
        ])->value('facets_count'));

        $this->assertSame(11, Lender::where('name', 'RESIMAC')->withCount([
            'facets' => fn ($q) => $q->forAppendices('No Doc'),
        ])->value('facets_count'));

        $this->assertSame(1, Lender::where('name', 'GROW')->count());

        $this->assertSame(11, Lender::where('name', 'GROW')->withCount([
            'facets' => fn ($q) => $q->forAppendices('Low Doc'),
        ])->value('facets_count'));

        $this->assertSame(11, Lender::where('name', 'GROW')->withCount([
            'facets' => fn ($q) => $q->forAppendices('No Doc'),
        ])->value('facets_count'));
    }

    public function commercialLowDocProvider(): iterable
    {
        yield 'Angle' => [
            'Angle',
            'Low Doc',
            'lender-logo-angle',
        ];

        yield 'Resimac' => [
            'Resimac',
            'No Doc',
            'lender-logo-resimac',
        ];
    }
}
