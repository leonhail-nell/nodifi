<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant;
use Illuminate\Support\Arr;
use Tests\Unit\Lenders\Money3\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Money3', 'Lenders-Money3-Mapping');

it('correctly maps an applicant', function () {
    expect(
        Arr::except(
            Applicant::fromModel($this->application->primaryApplicant())->toArray(),
            ['id', 'employments.0.id', 'employments.1.id', 'employments.2.id']
        )
    )->toMatchSnapshot();
});

it('correctly maps dependants and dependants age', function () {
    $applicant = $this->application->primaryApplicant();
    $applicant->number_of_dependants = 2;
    $applicant->age_of_dependants = '10,18';
    $applicant->save();

    $applicant = Applicant::fromModel($applicant);

    tap($applicant->toArray(), function (array $applicant) {
        expect($applicant)->toHaveKey('dependants');
        expect($applicant)->toHaveKey('dependantsAge');
        expect($applicant['dependants'])->toBe(2);
        expect($applicant['dependantsAge'])->toBe('10,18');
    });
});

it('does not include dependants age if dependants is zero', function () {
    $applicant = $this->application->primaryApplicant();
    $applicant->number_of_dependants = 0;
    $applicant->save();

    $applicant = Applicant::fromModel($applicant);

    $this->assertArrayNotHasKey('dependantsAge', $applicant->toArray());
});
