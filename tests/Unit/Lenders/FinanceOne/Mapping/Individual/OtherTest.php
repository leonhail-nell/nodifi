<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Other;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps other', function () {
    expect(
        Other::fromPerson($this->application->primaryApplicant())->toArray()
    )->toMatchSnapshot();
});

it('includes change information if circumstances changes is true', function () {
    $this->application->primaryApplicant()->update([
        'lender' => [
            'financeOne' => [
                'otherHasCircumstancesChanging' => true,
            ],
        ],
    ]);

    $other = Other::fromPerson($this->application->primaryApplicant())->toArray();

    expect($other['circumstancesChanging'])->toBeTrue();
    expect($other)->toHaveKey('changeInformation');
});

it('excludes change information if circumstances changes is false', function () {
    $this->application->primaryApplicant()->update([
        'lender' => [
            'financeOne' => [
                'otherHasCircumstancesChanging' => false,
            ],
        ],
    ]);

    $other = Other::fromPerson($this->application->primaryApplicant())->toArray();

    expect($other['circumstancesChanging'])->toBeFalse();
    $this->assertArrayNotHasKey('changeInformation', $other);
});
