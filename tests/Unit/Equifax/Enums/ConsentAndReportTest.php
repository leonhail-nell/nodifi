<?php

declare(strict_types=1);

use App\Equifax\Enums\ConsentAndReport;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Enums');

it('identifies consumer and report value from request', function (
    ConsentAndReport $consentAndReport,
    ConsentAndReport $expected,
) {
    $request = new FakeEquifaxApplyRequest([
        'consentAndReport' => [
            $consentAndReport->value,
        ],
    ]);

    expect(ConsentAndReport::fromCollection(collect($request)))->toBe($expected);
})->with([
    [ConsentAndReport::ConsumerCommercial, ConsentAndReport::ConsumerCommercial],
    [ConsentAndReport::Consumer, ConsentAndReport::Consumer],
]);
