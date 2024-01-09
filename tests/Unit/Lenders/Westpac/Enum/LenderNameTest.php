<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\Enum\Application\LenderName;
use App\Models\Application\Loan;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('resolves lender name from loan', function (LenderSlug $slug, LenderName $name) {
    $loan = Loan::factory()->{$slug->value}()->make();

    expect(LenderName::fromLoan($loan))->toBe($name);
})->with([
    'Capital Finance' => [LenderSlug::Capital, LenderName::CapitalFinance],
    'Westpac' => [LenderSlug::Westpac, LenderName::Westpac],
]);

it('handles no lender selection', function () {
    $loan = Loan::factory()->make([
        'actual_lender_id' => null,
    ]);

    expect(LenderName::fromLoan($loan))->toBeNull();
});
