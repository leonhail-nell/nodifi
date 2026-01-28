<?php

declare(strict_types=1);

namespace Tests\Feature\BrokerBible;

use App\Jobs\ParseProductBible;
use App\Models\Knowledge\Lender;
use App\Models\Knowledge\LenderFacet;
use App\Nodifi\BrokerBible\DocumentConfig;
use App\Nodifi\BrokerBible\Enums\Category;
use App\Nodifi\BrokerBible\Enums\Industry;
use App\Nodifi\BrokerBible\Parser;
use Illuminate\Support\Facades\App;
use Tests\Concerns\HasNodifiKnowledge;
use Tests\TestCase;

uses(
    TestCase::class,
    HasNodifiKnowledge::class,
)->group('Knowledge');

it('creates lenders from the commercial facilities sheet', function (string $name, string $logo) {
    App::make(ParseProductBible::class, [
        'config' => new DocumentConfig(
            documentId: 'abc123',
            sheetId: '1234',
            type: Parser::COMMERCIAL_FACILITY,
            path: base_path('tests/Fixtures/broker-bible/commercial-facility-health-medical.csv'),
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
})->with('commercialFacilityLenderProvider');

it('creates facets from the commercial facilities sheet', function () {
    App::make(ParseProductBible::class, [
        'config' => new DocumentConfig(
            documentId: 'abc123',
            sheetId: '1234',
            type: Parser::COMMERCIAL_FACILITY,
            path: base_path('tests/Fixtures/broker-bible/commercial-facility-health-medical.csv'),
            category: Category::Health,
            industry: Industry::Medical
        ),
    ])->handle();

    $lender = Lender::with('facets')->firstWhere('name', 'NAB');

    $this->assertTrue(in_array(Category::Health->name, $lender->categories['classification']));
    $this->assertTrue(in_array(Industry::Medical->name, $lender->categories['industry']));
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
});

dataset('commercialFacilityLenderProvider', function () {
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
});
