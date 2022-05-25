<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use Illuminate\Foundation\Testing\Assert;
use Tests\Unit\Lixi\Resource\MappingTest;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class PersonApplicantTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_a_person_applicant()
    {
        $applicant = new PersonApplicant($this->fixture('person-applicant'));

        Assert::assertArraySubset([
            'first_name' => 'Elliot',
            'middle_name' => 'Lewis',
            'last_name' => 'Bloem',
            'date_of_birth' => null,
            'primary_country_of_citizenship' => 'AU',
            'gender' => 'Male',
            'marital_status' => 'Married',
            'email' => 'elliot.bloem+1@nodifi.com.au',
            'mobile_phone' => '0419845874',
            'income' => [],
        ], $applicant->toNodifi());
    }

    /** @test */
    public function it_correctly_maps_an_employed_person_applicant()
    {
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
            'income' => [
                [
                    'kind_id' => '12-28',
                    'start_date' => '2017-04-05',
                ],
                [
                    'kind_id' => '12-29',
                    'start_date' => '2009-04-04',
                ],
            ],
        ], $applicant->toNodifi());
    }

    /** @test */
    public function it_correctly_maps_not_employed_person_applicant()
    {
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
            'income' => [
                [
                    'kind_id' => '12-2',
                    'start_date' => '2020-03-16',
                ],
                [
                    'kind_id' => '12-28',
                    'start_date' => '2017-04-05',
                ],
            ],
        ], $applicant->toNodifi());
    }
}
