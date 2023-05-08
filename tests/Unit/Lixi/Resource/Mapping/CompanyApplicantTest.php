<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Enum\Kinds\Person;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;
use Illuminate\Support\Arr;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class CompanyApplicantTest extends Mapping
{
    /** @test */
    public function it_correctly_maps_a_company_applicant(): void
    {
        $applicant = new CompanyApplicant($this->fixture('company-applicant'));

        $this->assertSame([
            'kind_id' => '5-2',
            'abn_number' => '123456789',
            'business_legal_name' => 'Company 1 Pty Ltd',
            'registered_business_name' => 'Company 1',
            'business_phone_number' => '0400000000',
        ], $applicant->toNodifi());
    }

    /** @test */
    public function it_maps_business_name_to_legal_name_if_company_name_is_missing(): void
    {
        $fixture = tap($this->fixture('company-applicant'), function (&$fixture) {
            Arr::forget($fixture, '@CompanyName');
        });

        $applicant = new CompanyApplicant($fixture);

        Assert::assertArraySubset([
            'registered_business_name' => 'Company 1',
            'business_legal_name' => 'Company 1',
        ], $applicant->toNodifi());
    }

    /** @test */
    public function it_maps_the_company_applicant_contact()
    {
        $fixture = tap($this->fixture('company-applicant'), function (&$fixture) {
            Arr::set($fixture, 'Contact.ContactPerson.@FirstName', 'Michael');
            Arr::set($fixture, 'Contact.ContactPerson.@Surname', 'Dyrynda');
            Arr::set($fixture, 'Contact.OfficeMobile.@Number', '61498765432');
        });

        $applicant = new CompanyApplicant($fixture);

        $this->assertEqualsCanonicalizing([
            'kind_id' => Person::individual()->value,
            'first_name' => 'Michael',
            'last_name' => 'Dyrynda',
            'mobile_phone' => '0498765432',
            'other_phone' => '0400000000',
            'email' => 'company.1@nodifi.com.au',
        ], $applicant->contact->toNodifi());
    }
}
