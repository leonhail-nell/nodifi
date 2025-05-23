<?php

declare(strict_types=1);

use App\Equifax\BeneficialOwner\Data\BeneficialOwnerData;
use App\Models\Application\EquifaxReport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-BeneficialOwner');

it('maps body data correctly', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'form_request' => [
                'acn' => '000425865',
            ],
        ]);

    expect($dto = BeneficialOwnerData::fromEquifaxReport($equifaxReport))
        ->toBeInstanceOf(BeneficialOwnerData::class)
        ->acn->toBe('000425865')
        ->and($dto->toArray())
        ->toMatchArray([
            'com:request' => [
                'com:organisation-number' => '000425865',
            ],
        ]);
});
