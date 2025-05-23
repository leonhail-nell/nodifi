<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\CompanyFileCurrentData;
use App\Models\Application\EquifaxReport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

it('maps body data correctly', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'form_request' => [
                'acn' => '000425865',
            ],
        ]);

    expect($dto = CompanyFileCurrentData::fromEquifaxReport($equifaxReport))
        ->toBeInstanceOf(CompanyFileCurrentData::class)
        ->acn->toBe('000425865')
        ->and($dto->toArray())
        ->toMatchArray([
            'cfc:request' => [
                'cfc:organisation-number' => '000425865',
            ],
        ]);
});
