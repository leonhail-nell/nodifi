<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential\Previous;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps previous occupancy', function () {
    expect(
        Previous::fromOccupancy($this->application->primaryApplicant()->previous_occupancy)->toArray()
    )->toMatchSnapshot();
});
