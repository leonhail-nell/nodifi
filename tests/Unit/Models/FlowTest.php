<?php

declare(strict_types=1);

use App\Models\Flex\Flow;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Models');

it('identifies b2c flows', function (string $flow, bool $expected): void {
    $flow = Flow::factory()->make([
        'slug' => $flow,
    ]);

    $this->assertSame($expected, $flow->isB2CFlow());
})->with('flowsProvider');

dataset('flowsProvider', function () {
    yield 'B2C correct flow' => ['b2c-test-flow', true];

    yield 'B2C incorrect flow' => ['test-b2c-flow', false];

    yield 'B2B Flow' => ['b2b-test-flow', false];

    yield 'Lender Submission Flow' => ['lender-submission-test-flow', false];
});
