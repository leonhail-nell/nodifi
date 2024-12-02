<?php

declare(strict_types=1);

use App\Equifax\BeneficialOwner\Data\BeneficialOwnerData;
use App\Equifax\BeneficialOwner\Data\RequestData;
use App\Equifax\BeneficialOwner\Requests\BeneficialOwnerFormRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-BeneficialOwner');

it('maps body data correctly', function () {
    expect($dto = BeneficialOwnerData::fromRequest(
        BeneficialOwnerFormRequest::create('/', 'POST', [
            'acn' => '000425865',
        ])))
        ->request->toBeInstanceOf(RequestData::class)
        ->request->organisationNumber->toBe('000425865')
        ->and($dto->toArray())
        ->toMatchArray([
            'com:request' => [
                'com:organisation-number' => '000425865',
            ],
        ]);
});
