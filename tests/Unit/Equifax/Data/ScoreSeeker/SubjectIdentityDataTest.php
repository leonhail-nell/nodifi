<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\Address\AddressData;
use App\Equifax\Data\ScoreSeeker\SubjectIdentityData;
use App\Equifax\Enums\Gender;
use Illuminate\Support\Facades\Date;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps customer data correctly', function () {
    expect(SubjectIdentityData::from(new FakeScoreSeekerRequest()))
        ->toArray()->toMatchSnapshot()

        ->currentName->familyName->toBe('Hunt')
        ->currentName->firstGivenName->toBe('Anne')
        ->currentName->otherGivenName->toBe('Smith')
        ->driversLicence->driversLicenceNumber->toBe('758811G')
        ->genderCode->toBe(Gender::Male)
        ->dateOfBirth->toEqual(Date::parse('1970-01-26'))
        ->employment->employer->employerName->toBe('DATA FISH PTY LTD')
        ->addresses->address->toHaveCount(2)
        ->addresses->address->toHaveKeys([0, 1])
        ->addresses->address->toContainOnlyInstancesOf(AddressData::class);
});
