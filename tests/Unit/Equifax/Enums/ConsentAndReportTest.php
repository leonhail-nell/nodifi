<?php

declare(strict_types=1);

use App\Equifax\Enums\ConsentAndReport;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Enums');

it('identifies consent and report value from request', function (
    /** @var \App\Equifax\Enums\ConsentAndReport[] */
    array $consentAndReport,
    ConsentAndReport $expected,
) {
    $request = new FakeEquifaxApplyRequest([
        'consentAndReport' => $consentAndReport,
    ]);

    expect(ConsentAndReport::fromCollection(collect($request)))->toBe($expected);
})->with([
    'Default' => [
        [
            ConsentAndReport::Default->value,
        ],
        ConsentAndReport::Default,
    ],
    'Consumer Commercial' => [
        [
            ConsentAndReport::Default->value,
            ConsentAndReport::ConsumerCommercial->value,
        ],
        ConsentAndReport::ConsumerCommercial,
    ],
    'Commercial Consumer' => [
        [
            ConsentAndReport::Default->value,
            ConsentAndReport::CommercialConsumer->value,
        ],
        ConsentAndReport::CommercialConsumer,
    ],
]);
