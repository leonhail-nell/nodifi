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
class OtherIncomeParserTest extends TestCase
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
    public function it_creates_lenders_from_the_consumer_other_income_sheet(
        string $name,
        array $categories,
        string $logo
    ): void {
        (new ParseProductBible(new DocumentConfig(
            documentId: 'abc123',
            sheetId: '1234',
            type: Parser::CONSUMER_OTHER_INCOME,
            path: base_path('tests/fixtures/broker-bible/consumer-other-income.csv'),
        )))->handle();

        $lender = Lender::with('facets')->firstWhere([
            'name' => $name,
            'logo' => $logo,
        ]);

        foreach ($categories as $assertion => $expected) {
            $this->assertSame($expected, $lender->{$assertion}());
        }

        $this->assertNotNull($lender->active_from);

        $this->assertEmpty($lender->loan_types);

        // There are 37 facets in the consumer-other-income fixture
        $this->assertSame(37, $lender->facets->where('loan_type', 'Other Income')->count());
    }

    /** @test */
    public function it_creates_facets_from_the_consumer_other_income_sheet(): void
    {
        (new ParseProductBible(new DocumentConfig(
            documentId: 'abc123',
            sheetId: '1234',
            type: Parser::CONSUMER_OTHER_INCOME,
            path: base_path('tests/fixtures/broker-bible/consumer-other-income.csv'),
        )))->handle();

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

    public function consumerSecuredLenderProvider(): iterable
    {
        yield 'AMMF' => [
            'AMMF',
            ['isPrime' => true, 'isMidPrime' => false, 'isSubPrime' => false],
            'lender-logo-ammf',
        ];

        yield 'AFS' => [
            'AFS',
            ['isPrime' => true, 'isMidPrime' => false, 'isSubPrime' => false],
            'lender-logo-afs',
        ];

        yield 'Finance One' => [
            'Finance 1',
            ['isPrime' => false, 'isMidPrime' => false, 'isSubPrime' => true],
            'lender-logo-finance1',
        ];
    }
}
