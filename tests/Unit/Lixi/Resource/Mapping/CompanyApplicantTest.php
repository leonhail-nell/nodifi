<?php

declare(strict_types=1);

use App\Nodifi\Enum\Kinds\Person;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;
use Illuminate\Support\Arr;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

describe(CompanyApplicant::class, function () {
    it('correctly maps a company applicant', function () {
        $applicant = new CompanyApplicant($this->fixture('company-applicant'));

        expect($applicant->toNodifi())->toBe([
            'kind_id' => '5-2',
            'external_reference' => '91827364',
            'abn_number' => '123456789',
            'acn_number' => null,
            'date_registered_abn' => null,
            'date_registered_gst' => null,
            'business_legal_name' => 'Company 1 Pty Ltd',
            'business_phone_number' => '0400000000',
            'registered_business_name' => 'Company 1',
            'nature_of_business' => null,
        ]);
    });

    it('maps business name to legal name if company name is missing', function () {
        $fixture = tap($this->fixture('company-applicant'), function (&$fixture) {
            Arr::forget($fixture, '@CompanyName');
        });

        $applicant = new CompanyApplicant($fixture);

        Assert::assertArraySubset([
            'registered_business_name' => 'Company 1',
            'business_legal_name' => 'Company 1',
        ], $applicant->toNodifi());
    });

    it('maps the company applicant contact', function () {
        $fixture = tap($this->fixture('company-applicant'), function (&$fixture) {
            Arr::set($fixture, 'Contact.ContactPerson.@FirstName', 'Michael');
            Arr::set($fixture, 'Contact.ContactPerson.@Surname', 'Dyrynda');
            Arr::set($fixture, 'Contact.OfficeMobile.@Number', '61498765432');
        });

        $applicant = new CompanyApplicant($fixture);

        expect($applicant->contact->toNodifi())->toEqualCanonicalizing([
            'kind_id' => Person::individual()->value,
            'first_name' => 'Michael',
            'last_name' => 'Dyrynda',
            'mobile_phone' => '0498765432',
            'other_phone' => '0400000000',
            'email' => 'company.1@nodifi.com.au',
        ]);
    });

    it('correctly maps crm reference if present', function () {
        $applicant = new CompanyApplicant($this->fixture('company-applicant'));

        expect($applicant->toNodifi())->toMatchArray([
            'external_reference' => '91827364',
        ]);
    });

    it('correctly maps crm reference if not present', function (?string $reference) {
        $fixture = $this->fixture('company-applicant');

        Arr::set($fixture, '@CRMReferenceNumber', $reference);

        $applicant = new CompanyApplicant($fixture);

        expect($applicant->toNodifi())->toMatchArray([
            'external_reference' => null,
        ]);
    })->with([
        'Empty' => [''],
        'Empty-ish' => ['   '],
        'Null' => [null],
    ]);

    it('maps abn and gst dates when set', function () {
        $applicant = new CompanyApplicant([
            '@ABNActiveFrom' => '2000-07-01',
            '@GSTRegisteredDate' => '2000-08-01',
        ]);

        expect($applicant->toNodifi())
            ->{'date_registered_abn'}->toBe('2000-07-01')
            ->{'date_registered_gst'}->toBe('2000-08-01');
    });

    it('maps nature of business when set', function () {
        $applicant = new CompanyApplicant([
            'Business' => [
                '@Industry' => 'Some testing business',
            ],
        ]);

        expect($applicant->toNodifi())->{'nature_of_business'}->toBe('Some testing business');
    });
});
