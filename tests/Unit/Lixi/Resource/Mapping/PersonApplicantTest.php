<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use Illuminate\Support\Arr;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

describe(PersonApplicant::class, function () {
    it('correctly maps a person applicant', function () {
        $applicant = new PersonApplicant($this->fixture('person-applicant'));

        Assert::assertArraySubset([
            'kind_id' => '4-2',
            'first_name' => 'Elliot',
            'middle_name' => 'Lewis',
            'last_name' => 'Bloem',
            'date_of_birth' => null,
            'primary_country_of_citizenship' => 'Australia',
            'gender' => 'Male',
            'marital_status' => 'Married',
            'email' => 'elliot.bloem+1@nodifi.com.au',
            'mobile_phone' => '0419845874',
        ], $applicant->toNodifi());
    });

    it('correctly maps an employed person applicant', function () {
        $applicant = new PersonApplicant($this->fixture('employed-person-applicant'));

        Assert::assertArraySubset([
            'first_name' => 'Kick',
            'middle_name' => null,
            'last_name' => 'Butt',
            'date_of_birth' => '1991-08-10',
            'primary_country_of_citizenship' => null,
            'gender' => 'Other',
            'marital_status' => 'Single',
            'email' => 'elliot.bloem+2@nodifi.com.au',
            'mobile_phone' => '0419845874',
        ], $applicant->toNodifi());
    });

    it('correctly maps not employed person applicant', function () {
        $applicant = new PersonApplicant($this->fixture('not-employed-person-applicant'));

        Assert::assertArraySubset([
            'first_name' => 'Kick',
            'middle_name' => null,
            'last_name' => 'Butt',
            'date_of_birth' => '1991-08-10',
            'primary_country_of_citizenship' => null,
            'gender' => 'Other',
            'marital_status' => 'Single',
            'email' => 'elliot.bloem+2@nodifi.com.au',
            'mobile_phone' => '0419845874',
        ], $applicant->toNodifi());
    });

    it('correctly maps crm reference if present', function () {
        $applicant = new PersonApplicant($this->fixture('person-applicant'));

        expect($applicant->toNodifi())->toMatchArray([
            'external_reference' => '1234567',
        ]);
    });

    it('correctly maps crm reference if not present', function (?string $reference) {
        $fixture = $this->fixture('person-applicant');

        Arr::set($fixture, '@CRMReferenceNumber', $reference);

        $applicant = new PersonApplicant($fixture);

        expect($applicant->toNodifi())->toMatchArray([
            'external_reference' => null,
        ]);
    })->with([
        'Empty' => [''],
        'Empty-ish' => ['   '],
        'Null' => [null],
    ]);
});
