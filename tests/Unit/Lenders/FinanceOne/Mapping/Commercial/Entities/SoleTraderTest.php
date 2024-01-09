<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\SoleTrader;
use App\Lenders\Integrations\FinanceOne\Enum\ContactMethods;
use App\Lenders\Integrations\FinanceOne\Enum\IncomeType;
use App\Lenders\Integrations\FinanceOne\Enum\LicenceClass;
use App\Lenders\Integrations\FinanceOne\Enum\LicenceType;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\MocksSnowflakes;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(
    ApplicationSubmission::class,
    MocksSnowflakes::class,
)->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps the sole trader', function () {
    $soleTrader = SoleTrader::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect(
        Arr::except(
            $soleTrader,
            ['residential.postal.address']
        )
    )->toMatchSnapshot();
});

it('always set the marine license to empty array', function () {
    $soleTrader = SoleTrader::fromPerson($this->application->getPrimaryPerson());

    expect($soleTrader->licence->marineLicences)->toBeArray();
    expect($soleTrader->licence->marineLicences)->toBeEmpty();
});

it('correctly maps the contact methods of sole trader', function () {
    $soleTrader = SoleTrader::fromPerson($this->application->getPrimaryPerson());

    expect($soleTrader->personal->contactMethods[0]->type)->toBe(ContactMethods::mobilePhone());
    expect($soleTrader->personal->contactMethods[0]->value->value)->toBe('0413688492');
});

it('correctly maps the sole traders income', function () {
    $director = SoleTrader::fromPerson($this->application->getPrimaryPerson());

    expect($director->incomes[0]->type)->toBe(IncomeType::paygIncome());
    expect($director->incomes[0]->value)->toEqual(Money::make(119442.00));
});

it('can access lender fields', function () {
    $person = $this->application->getPrimaryPerson();

    expect($person->lender->financeOne->isExistingClient)->toBeFalse();
    expect($person->lender->financeOne->otherHasCircumstancesChanging)->toBeFalse();
    expect($person->lender->financeOne->driversLicenceHasSpecialRestriction)->toBeFalse();

    EnumAssertions::assertSameEnum(LicenceClass::personalWatercraft(), $person->lender->financeOne->driversLicenceClass);
    EnumAssertions::assertSameEnum(LicenceType::learner(), $person->lender->financeOne->driversLicenceType);

    $this->assertStringContainsString($person->lender->financeOne->otherChangeInformation, 'Sample details');
    $this->assertStringContainsString($person->lender->financeOne->creditHistory, 'A brief history');
});
