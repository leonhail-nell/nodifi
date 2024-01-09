<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\ApplicantNccp;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('correctly maps an address for primary individual applicant', function () {
    expect(
        ApplicantNccp::fromModel($this->application->getPrimaryPerson())->toArray()
    )->toMatchSnapshot();
});
