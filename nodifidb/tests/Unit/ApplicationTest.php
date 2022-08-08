<?php

namespace Tests\Unit;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Services\CalculateService;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;
use Tests\TenantedTestCase;

class ApplicationTest extends TenantedTestCase
{
    /** @test */
    public function it_generates_a_guid_when_creating_a_new_application_record()
    {
        $application = Application::create();

        $this->assertNotNull($application->guid);
        $this->assertTrue(Uuid::isValid($application->guid));
    }

    /** @test */
    public function it_uses_an_existing_guid_if_it_has_been_specified()
    {
        $application = Application::create([
            'guid' => $guid = (string) Str::uuid(),
        ]);

        $this->assertSame($guid, $application->guid);
    }

    /** @test */
    public function it_can_accept_null_primary_applicant_first_name()
    {
        $application = Application::create();
        $kind = Resources::getModel('kinds')->find('3-2');
        $primary = tap($application->people()->create(['last_name' => 'Doe']), function (Person $person) use ($kind) {
            /** @var \App\Models\Application\Part $part */
            $part = $person->parentParts()->create(['priority' => 1]);
            $part->kind()->associate($kind)->save();
        });

        $this->assertEquals('Doe', $application->primaryApplicantName());
    }

     /** @test */
    public function it_can_accept_null_primary_applicant_last_name()
    {
        $application = Application::create();
        $kind = Resources::getModel('kinds')->find('3-2');
        $primary = tap($application->people()->create(['first_name' => 'John']), function (Person $person) use ($kind) {
            /** @var \App\Models\Application\Part $part */
            $part = $person->parentParts()->create(['priority' => 1]);
            $part->kind()->associate($kind)->save();
        });

        $this->assertEquals('John', $application->primaryApplicantName());
    }

     /** @test */
    public function it_can_accept_blank_primary_applicant_last_name_and_first_name()
    {
        $application = Application::create();
        $kind = Resources::getModel('kinds')->find('3-2');
        $primary = tap($application->people()->create(['first_name' => ' ', 'last_name' => ' ']), function (Person $person) use ($kind) {
            /** @var \App\Models\Application\Part $part */
            $part = $person->parentParts()->create(['priority' => 1]);
            $part->kind()->associate($kind)->save();
        });

        $this->assertEquals(Null, $application->primaryApplicantName());
    }

    /** @test */
    public function it_can_accept_null_primary_applicant_last_name_and_first_name()
    {
        $application = Application::create();
        $kind = Resources::getModel('kinds')->find('3-2');
        $primary = tap($application->people()->create(['first_name' => Null, 'last_name' => Null]), function (Person $person) use ($kind) {
            /** @var \App\Models\Application\Part $part */
            $part = $person->parentParts()->create(['priority' => 1]);
            $part->kind()->associate($kind)->save();
        });

        $this->assertEquals(Null, $application->primaryApplicantName());
    }

    /** @test */
    public function it_will_return_the_correct_value_of_app_loan_type()
    {
        // Note: 
        // Loan types 'Property Finance' and 'Novated Lease' aren't really used 
        // so they just return the same app loan type as 'Asset Finance'
        // because there is no accurate corresponding app-loan-type available.
        // This may change in future, in which case, the expected values can be updated here.

        $arr = [

            // consumer

            [
                'input' => [
                    'loan_type' => 'Asset Finance',
                    'finance_for_business_purposes' => 'No'
                ],
                'assert' => 'Consumer Asset'
            ],
            [
                'input' => [
                    'loan_type' => 'Unsecured',
                    'finance_for_business_purposes' => 'No'
                ],
                'assert' => 'Personal Loan'
            ],
            [
                'input' => [
                    'loan_type' => 'Property Finance',
                    'finance_for_business_purposes' => 'No'
                ],
                'assert' => 'Consumer Asset'
            ],
            [
                'input' => [
                    'loan_type' => 'Novated Lease',
                    'finance_for_business_purposes' => 'No'
                ],
                'assert' => 'Consumer Asset'
            ],

            // commercial

            [
                'input' => [
                    'loan_type' => 'Asset Finance',
                    'finance_for_business_purposes' => 'Yes'
                ],
                'assert' => 'Commercial Asset'
            ],
            [
                'input' => [
                    'loan_type' => 'Unsecured',
                    'finance_for_business_purposes' => 'Yes'
                ],
                'assert' => 'Business Funding'
            ],
            [
                'input' => [
                    'loan_type' => 'Property Finance',
                    'finance_for_business_purposes' => 'Yes'
                ],
                'assert' => 'Commercial Asset'
            ],
            [
                'input' => [
                    'loan_type' => 'Novated Lease',
                    'finance_for_business_purposes' => 'Yes'
                ],
                'assert' => 'Commercial Asset'
            ]
        ];

        foreach ($arr as $item) {
            $application = Application::create();
            $loan = tap($application->loan()->create([
                'loan_type' => $item['input']['loan_type'],
                'finance_for_business_purposes' => $item['input']['finance_for_business_purposes']
            ]));
            $this->assertEquals($item['assert'], $application->appLoanType());
        }

    }

    /** @test */
    public function it_will_return_null_if_loan_type_is_null()
    {
        $application = Application::create();
        $loan = tap($application->loan()->create(['loan_type' => Null]));

        $this->assertEquals(Null, $application->appLoanType());
    }

}
