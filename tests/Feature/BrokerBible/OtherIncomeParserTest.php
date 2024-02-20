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
    array $categories,
    string $logo,
): void {
    App::make(ParseProductBible::class, [
        'config' => new DocumentConfig(
            documentId: 'abc123',
            sheetId: '1234',
            type: Parser::CONSUMER_OTHER_INCOME,
            path: base_path('tests/fixtures/broker-bible/consumer-other-income.csv'),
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

    $this->assertEmpty($lender->loan_types);

    // There are 37 facets in the consumer-other-income fixture
    $this->assertSame(37, $lender->facets->where('loan_type', 'Other Income')->count());
})->with('consumerSecuredLenderProvider');

it('creates facets from the consumer other income sheet', function (): void {
    App::make(ParseProductBible::class, [
        'config' => new DocumentConfig(
            documentId: 'abc123',
            sheetId: '1234',
            type: Parser::CONSUMER_OTHER_INCOME,
            path: base_path('tests/fixtures/broker-bible/consumer-other-income.csv'),
        ),
    ])->handle();

    $lender = Lender::with('facets')->firstWhere('name', 'AMMF');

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

dataset('consumerSecuredLenderProvider', function () {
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
});
