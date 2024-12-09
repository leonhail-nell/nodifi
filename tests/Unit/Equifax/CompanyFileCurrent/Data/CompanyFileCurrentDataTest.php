<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\CompanyFileCurrentData;
use App\Equifax\CompanyFileCurrent\Data\RequestData;
use App\Equifax\CompanyFileCurrent\Requests\CompanyFileCurrentFormRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

it('maps body data correctly', function () {
    expect($dto = CompanyFileCurrentData::fromRequest(
        CompanyFileCurrentFormRequest::create('/', 'POST', [
            'acn' => '000425865',
        ])))
        ->request->toBeInstanceOf(RequestData::class)
        ->request->organisationNumber->toBe('000425865')
        ->and($dto->toArray())
        ->toMatchArray([
            'cfc:request' => [
                'cfc:organisation-number' => '000425865',
            ],
        ]);
});
