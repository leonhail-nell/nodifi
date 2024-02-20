<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current\StandardEmployment as CurrentStandardEmployment;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Previous\StandardEmployment as PreviousStandardEmployment;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\StandardEmployment\PointOfContact;
use App\Lenders\Integrations\FinanceOne\Enum\State;
use App\Models\Application\Income;
use Illuminate\Validation\ValidationException;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps standard employment', function (string $incomeSituation, ?string $endDate, $class) {
    $income = $this->application->incomes->first->isPAYGEmployment();
    $income->update(
        [
            'end_date' => $endDate,
            'income_situation' => $incomeSituation,
            'employer_name' => 'Test Company',
        ]
    );

    expect($class::fromIncome($income)->toArray())->toMatchSnapshot();
})->with('employmentProvider');

it('correctly maps income that has address', function (string $incomeSituation, ?string $endDate, $class) {
    $income = $this->application->incomes->first->isPAYGEmployment();
    $income->update(
        [
            'end_date' => $endDate,
            'income_situation' => $incomeSituation,
            'employer_name' => 'Test Company',
        ]
    );

    $standardEmployment = $class::fromIncome($income)->toArray();

    expect($standardEmployment)->toHaveKey('address');

    expect($standardEmployment['address'])->toBe([
        'street' => '6 Halton St',
        'suburb' => 'Balcatta',
        'state' => State::wa(),
        'postcode' => '6021',
    ]);
})->with('employmentProvider');

it('set the end date to null if current income', function () {
    $income = $this->application->incomes->first->isPAYGEmployment();
    $income->update(
        [
            'end_date' => '2012-01-01',
            'income_situation' => 'current',
        ]
    );

    expect(CurrentStandardEmployment::fromIncome($income)->toArray()['endDate'])->toBeNull();
});

it('set the contact correctly', function (string $incomeSituation, ?string $endDate, $class) {
    $income = $this->application->incomes->first->isPAYGEmployment();

    expect($class::fromIncome($income)->toArray()['contact'])->not->toBeNull();
    expect($class::fromIncome($income)->toArray()['contact']['phone'])->not->toBeNull();
})->with('employmentProvider');

it('returns error if contact phone null', function (string $incomeSituation, ?string $endDate, $class) {
    $this->expectException(ValidationException::class);

    $income = $this->application->incomes->first->isPAYGEmployment();
    $income->update(
        [
            'employment_contact_phone' => null,
            'contact_person_direct_mobile' => null,
        ]
    );

    $class::fromIncome($income)->toArray();

    $this->expectExceptionMessage('The phone field must have a value');
})->with('employmentProvider');

it('returns  n a if emploment contact person is null', function (string $incomeSituation, ?string $endDate, $class) {
    $income = $this->application->incomes->first->isPAYGEmployment();
    $income->update(
        [
            'employment_contact_person' => null,
        ]
    );

    expect($class::fromIncome($income)->toArray()['contact']['name'])->toBe('N/A');
})->with('employmentProvider');

it('returns correct employment contact person', function (string $incomeSituation, ?string $endDate, $class) {
    $income = $this->application->incomes->first->isPAYGEmployment();
    $income->update(
        [
            'employment_contact_person' => 'Jane Smith',
        ]
    );

    expect($class::fromIncome($income)->toArray()['contact']['name'])->toBe('Jane Smith');
})->with('employmentProvider');

it('returns sanitize emploment contact phone', function (string $incomeSituation, ?string $endDate, $class) {
    $income = $this->application->incomes->first->isPAYGEmployment();
    $income->update(
        [
            'employment_contact_phone' => '(03) 936 96399',
        ]
    );

    expect($class::fromIncome($income)->toArray()['contact']['phone'])->toBe('0393696399');
})->with('employmentProvider');

it('returns valid employment contact phone', function (
    string $phone,
    string $expected,
) {
    $income = Income::factory()->currentPaygEmployment()->make([
        'employment_contact_phone' => $phone,
    ]);

    $this->assertSame($expected, PointOfContact::fromIncome($income)->toArray()['phone']);
})->with('employerPhoneProvider');

dataset('employmentProvider', function () {
    return [
        'Current Income' => ['current', null, CurrentStandardEmployment::class],
        'Previous Income' => ['previous', '2021-02-01', PreviousStandardEmployment::class],
    ];
});

dataset('employerPhoneProvider', function () {
    return [
        'parenthesis' => ['(03) 936 96399', '0393696399'],
        'starts with 02' => ['0200000000', '0200000000'],
        'starts with 04' => ['0429005097', '0429005097'],
    ];
});
