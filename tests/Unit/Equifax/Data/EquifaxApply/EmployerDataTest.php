<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxApply\EmployerData;
use App\Equifax\Enums\EmploymentType;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps employer data correctly', function () {
    $request = new FakeEquifaxApplyRequest;
    expect(EmployerData::from($request->only('employerName')))
        ->name->toBe('DATA FISH PTY LTD')
        ->type->toBe(EmploymentType::Current);
});
