<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\DataTransferObjects\LiabilityType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds\Expense;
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

it('correctly maps a liability', function () {
    $application = $this->seedScenario(IndividualTrusteeWithYellowGoods::class, LenderSlug::Westpac);

    $dto = LiabilityType::fromLiability(
        $liability = Liability::query()->whereHas(
            'application',
            fn ($query) => $query->where('guid', $application->guid)
        )->first(),
    );

    expect($dto->UniqueID)->toBe(ModelStore::get($liability));
    expect($dto->clearingFromThisLoan)->toBe(YesNo::No);
    expect($dto->description)->toBe('A simple car loan');
    expect($dto->liabilityType)->toBe(Enum\Liability\LiabilityType::Other);
    expect($dto->unpaidBalance)->toEqual(Money::make(28_500));
    expect($dto->value)->toEqual(Money::make(33_500));

    expect($dto->expense)->toHaveCount(1);
    expect($dto->expense[0]->value)->toEqual(Money::make(545));
    expect($dto->expense[0]->periodUnit)->toEqual(Enum\PaymentPeriod\PeriodUnit::Monthly);
    EnumAssertions::assertSameEnumLabel(Expense::carLoan(), $dto->expense[0]->expenseType);
});
