<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\Employment;
use App\Lenders\Integrations\Macquarie\Enum\EmploymentType;
use App\Models\Application\Address;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\IncomeSituation;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('return employer address if employment job status is not other', function (string $jobStatus) {
    $person = $this->application->primaryApplicant();
    $person->incomes()->delete();

    $person->incomes()->save(
        $income = Income::factory()->create([
            'employment_job_status' => (string) EmploymentJobStatus::$jobStatus(),
            'income_situation' => (string) IncomeSituation::current(),
        ])
    )->application()->associate($this->application)->save();

    Address::factory()->create()->incomes()->save($income);

    expect(Employment::fromPerson($person)->toArray())->toHaveKey('employer_address');
})->with([
    'Full Time' => ['fullTime'],
    'Part Time' => ['partTime'],
    'Casual' => ['casual'],
    'Self Employed' => ['selfEmployedSoleTrader'],
]);

it('wil not include employer address if employment job status other', function () {
    $person = $this->application->primaryApplicant();
    $person->incomes()->delete();

    $person->incomes()->save(
        Income::factory()->centrelink()->make([
            'income_situation' => (string) IncomeSituation::current(),
            'employment_job_status' => (string) EmploymentJobStatus::otherIncome(),
        ])
    )->application()->associate($this->application)->save();

    $this->assertArrayNotHasKey('employer_address', Employment::fromPerson($person)->toArray());
});

it('will set the employment type to self employed by default', function () {
    $person = $this->application->primaryApplicant();

    $income = $person->incomes->first->isCurrent();
    $income->update([
        'employment_job_status' => null,
    ]);

    expect((string) Employment::fromPerson($person)->toArray()['employment_type'])->toBe((string) EmploymentType::selfEmployedContractor());
});

dataset('jobStatusProvider', function () {
});
