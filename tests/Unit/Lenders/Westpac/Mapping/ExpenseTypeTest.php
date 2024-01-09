<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\ExpenseType;
use App\Lenders\Integrations\Westpac\Enum\Lender\LenderName;
use App\Lenders\Integrations\Westpac\Enum\PaymentPeriod\PeriodUnit;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;
use Database\Seeders\Scenarios\IndividualTrusteeWithYellowGoods;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps expenses', function () {
    $this->seedScenario(IndividualTrusteeWithYellowGoods::class, LenderSlug::Westpac);

    $business = Business::with('expenses')->first();
    $dto = ExpenseType::fromExpense($business->expenses->first());

    expect($dto->UniqueID)->toBe(ModelStore::get($business->expenses->first()));
    $this->assertValidUlid($dto->ownership->UniqueID);
    $this->assertValidUlid($dto->ownership->percentOwned[0]->UniqueID);

    expect($dto->periodUnit)->toBe(PeriodUnit::Monthly);
    expect($dto->value)->toEqual(Money::make(545));

    expect($dto->lender->lenderName)->toBe(LenderName::MacquarieBank);

    expect($dto->ownership->percentOwned[0]->reference)->toBe(ModelStore::get($business));
    expect($dto->ownership->percentOwned[0]->percent)->toBe(100.00);

    EnumAssertions::assertSameEnumLabel(Kinds\Expense::carLoan(), $dto->expenseType);
});
