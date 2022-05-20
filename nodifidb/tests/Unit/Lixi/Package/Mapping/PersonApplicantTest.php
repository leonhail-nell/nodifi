<?php

namespace Tests\Unit\Lixi\Package\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

class PersonApplicantTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_a_person_applicant()
    {
        $applicant = new PersonApplicant($this->fixture('person-applicant'));

        $this->assertSame([
            'first_name' => 'Elliot',
            'middle_name' => 'Lewis',
            'last_name' => 'Bloem',
            'date_of_birth' => null,
            'primary_country_of_citizenship' => 'AU',
            'gender' => 'Male',
            'marital_status' => 'Married',
        ], $applicant->toNodifi());
    }
}
