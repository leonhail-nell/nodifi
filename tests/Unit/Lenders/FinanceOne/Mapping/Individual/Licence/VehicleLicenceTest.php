<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Licence\VehicleLicence;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps vehicle licence', function () {
    expect(
        VehicleLicence::fromPerson($this->application->primaryApplicant())->toArray()
    )->toMatchSnapshot();
});
