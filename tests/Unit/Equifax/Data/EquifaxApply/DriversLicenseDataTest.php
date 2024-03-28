<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxApply\DriversLicenseData;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps drivers license data correctly', function () {
    expect(DriversLicenseData::from(new FakeEquifaxApplyRequest))
        ->number->toBe('758811G');
});
