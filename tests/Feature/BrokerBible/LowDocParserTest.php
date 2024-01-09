<?php

namespace Tests\Feature\BrokerBible;

use App\Jobs\ParseProductBible;
use App\Models\Central\Lender;
use App\Models\Central\LenderFacet;
use App\Nodifi\BrokerBible\DocumentConfig;
use App\Nodifi\BrokerBible\Parser;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

uses(
    TestCase::class,
    DatabaseMigrations::class,
)->group('Central', 'BrokerBible');

it('creates lenders from the consumer other income sheet', function (
    string $name,
    string $docType,
    string $logo
): void {
    App::make(ParseProductBible::class, [
        'config' => new DocumentConfig(
            documentId: 'abc123',
            sheetId: '1234',
            type: Parser::COMMERCIAL_LOW_DOC,
            path: base_path('tests/fixtures/broker-bible/commercial-low-doc.csv'),
        ),
    ])->handle();

    $lender = Lender::with('facets')->firstWhere([
        'name' => $name,
        'logo' => $logo,
    ]);

    $this->assertNotNull($lender->active_from);

    // There are 11 facets in the commercial-low-doc fixture
    $this->assertSame(11, $lender->facets->where('loan_type', $docType)->count());
})->with('commercialLowDocProvider');

it('creates facets from the consumer other income sheet', function (): void {
    App::make(ParseProductBible::class, [
        'config' => new DocumentConfig(
            documentId: 'abc123',
            sheetId: '1234',
            type: Parser::COMMERCIAL_LOW_DOC,
            path: base_path('tests/fixtures/broker-bible/commercial-low-doc.csv'),
        ),
    ])->handle();

    $lender = Lender::with('facets')->firstWhere('name', 'Angle');

    $this->assertNotEmpty($lender->facets);

    expect(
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
    )->toMatchSnapshot();

    // Low Doc is not a loan type, so we shouldn't set it on the lender
    $this->assertEmpty($lender->fresh()->loan_types);
});

it('handles the same lender with different low doc requirements', function (): void {
    App::make(ParseProductBible::class, [
        'config' => new DocumentConfig(
            documentId: 'abc123',
            sheetId: '1234',
            type: Parser::COMMERCIAL_LOW_DOC,
            path: base_path('tests/fixtures/broker-bible/commercial-low-doc-duplicates.csv'),
        ),
    ])->handle();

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
});

dataset('commercialLowDocProvider', function () {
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
});
