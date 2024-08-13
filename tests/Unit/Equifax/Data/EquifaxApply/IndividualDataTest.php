<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxApply\Address\AddressData;
use App\Equifax\Data\EquifaxApply\IndividualData;
use App\Equifax\Enums\Gender;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Optional;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps customer data correctly', function () {
    expect(IndividualData::from(new FakeEquifaxApplyRequest()))
        ->currentName->familyName->toBe('Hunt')
        ->currentName->firstGivenName->toBe('Anne')
        ->currentName->otherGivenName->toBe('Smith')
        ->driversLicence->number->toBe('758811G')
        ->genderCode->toBe(Gender::Male)
        ->dateOfBirth->toEqual(Date::parse('1970-01-26'))
        ->employment->employer->name->toBe('DATA FISH PTY LTD')
        ->addresses->address->toHaveCount(2)
        ->addresses->address->toHaveKeys([0, 1])
        ->addresses->address->toContainOnlyInstancesOf(AddressData::class);
});

it('maps customer data correctly without employer name', function () {
    expect(IndividualData::from(new FakeEquifaxApplyRequest([
        'employerName' => null,
    ])))->employment->toBeInstanceOf(Optional::class);
});
