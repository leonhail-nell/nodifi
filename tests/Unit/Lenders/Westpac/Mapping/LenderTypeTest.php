<?php

declare(strict_types=1);

use App\Lenders\Integrations\Westpac\DataTransferObjects\LenderType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Values\FinancialInstitution;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps lender from expense', function () {
    $dto = LenderType::fromExpense(Expense::factory()->create([
        'financial_institution' => FinancialInstitution::bankOfSouthAustralia(),
    ]));

    expect($dto->lenderName)->toBe(Enum\Lender\LenderName::BankSA);
});
