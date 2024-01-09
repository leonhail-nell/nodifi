<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Personal;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps personal', function () {
    expect(
        Personal::fromPerson($this->application->primaryApplicant())->toArray()
    )->toMatchSnapshot();
});

it('returns not listed if visa type not set', function () {
    $applicant = Personal::fromPerson(
        $this->application->primaryApplicant()
    )->toArray();

    expect($applicant['visaType'])->toBe('not_listed');
});
