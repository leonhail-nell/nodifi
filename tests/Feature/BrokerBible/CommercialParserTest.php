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

it('creates lenders from the commercial secured sheet', function (
    string $name,
    array $categories,
    array $assetTypes,
    string $logo,
) {
    App::make(ParseProductBible::class, [
        'config' => new DocumentConfig(
            documentId: 'abc123',
            sheetId: '1234',
            type: Parser::COMMERCIAL_SECURED,
            path: base_path('tests/fixtures/broker-bible/commercial-secured.csv'),
        ),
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
})->with('commercialSecuredLenderProvider');

it('creates lenders from the commercial unsecured sheet', function (
    string $name,
    array $categories,
    string $logo,
) {
    App::make(ParseProductBible::class, [
        'config' => new DocumentConfig(
            documentId: 'abc123',
            sheetId: '1234',
            type: Parser::COMMERCIAL_UNSECURED,
            path: base_path('tests/fixtures/broker-bible/commercial-unsecured.csv'),
        ),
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
})->with('commercialUnsecuredLenderProvider');

it('creates facets from the commercial secured sheet', function () {
    App::make(ParseProductBible::class, [
        'config' => new DocumentConfig(
            documentId: 'abc123',
            sheetId: '1234',
            type: Parser::COMMERCIAL_SECURED,
            path: base_path('tests/fixtures/broker-bible/commercial-secured.csv'),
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
});

it('creates facets from the commercial unsecured sheet', function () {
    App::make(ParseProductBible::class, [
        'config' => new DocumentConfig(
            documentId: 'abc123',
            sheetId: '1234',
            type: Parser::COMMERCIAL_UNSECURED,
            path: base_path('tests/fixtures/broker-bible/commercial-unsecured.csv'),
        ),
    ])->handle();

    $lender = Lender::with('facets')->firstWhere('name', 'Moula');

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

dataset('commercialSecuredLenderProvider', function () {
    yield 'Angle' => [
        'Angle',
        ['isPrime' => true, 'isMidPrime' => false, 'isSubPrime' => false],
        ['Equipment', 'Heavy Vehicles', 'Light Vehicles', 'Trailers', 'Watercraft'],
        'lender-logo-angle',
    ];

    yield 'Liberty' => [
        'Liberty',
        ['isPrime' => true, 'isMidPrime' => true, 'isSubPrime' => true],
        ['Light Vehicles'],
        'lender-logo-liberty',
    ];

    yield 'Azora' => [
        'Azora',
        ['isPrime' => false, 'isMidPrime' => false, 'isSubPrime' => true],
        ['Equipment', 'Heavy Vehicles', 'Light Vehicles', 'Trailers', 'Yellow Goods'],
        'lender-logo-azora',
    ];
});

dataset('commercialUnsecuredLenderProvider', function () {
    yield 'Moula' => [
        'Moula',
        ['isPrime' => false, 'isMidPrime' => false, 'isSubPrime' => false],
        'lender-logo-moula',
    ];

    yield 'OnDeck' => [
        'OnDeck',
        ['isPrime' => false, 'isMidPrime' => false, 'isSubPrime' => false],
        'lender-logo-ondeck',
    ];

    yield 'Prospa' => [
        'Prospa',
        ['isPrime' => false, 'isMidPrime' => false, 'isSubPrime' => false],
        'lender-logo-prospa',
    ];

    yield 'Shift' => [
        'Shift',
        ['isPrime' => false, 'isMidPrime' => false, 'isSubPrime' => false],
        'lender-logo-shift',
    ];

    yield 'Zip' => [
        'Zip',
        ['isPrime' => false, 'isMidPrime' => false, 'isSubPrime' => false],
        'lender-logo-zip',
    ];
});
