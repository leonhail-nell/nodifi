<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\NodifiCRM\Jobs\SyncApplicationIndividuals;
use Carbon\Carbon;
use Mockery\MockInterface;
use Tests\Concerns\MocksForrest;
use Tests\TenantedTestCase;

use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class, MocksForrest::class)
    ->group('SalesforceNodifiCrm');

describe(SyncApplicationIndividuals::class, function () {
    beforeEach(function () {
        config([
            'services.salesforce_nodificrm.record_types' => [
                'account' => [
                    'individual' => 'individual-account-id',
                ],
                'contact' => 'contact-id',
            ],
        ]);
    });

    it('throws if can not find primary applicant', function () {
        withoutExceptionHandling();

        $this->mockNodifiCrm(function (MockInterface $mock) {
            $mock->shouldNotHaveBeenCalled();
        });

        $application = Application::factory()->create();
        SyncApplicationIndividuals::dispatch($application, 'fake-opportunity-id');
    })->throws(RuntimeException::class, 'No Primary Applicant found');

    it('creates the applicant for single applicant', function () {
        $this->mockNodifiCrm(function (MockInterface $mock) {
            $mock->shouldReceive('sobjects')->with('Account', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'individual-account-id',
                    'Name' => 'Jane Smith',
                ],
            ])->andReturn([
                'id' => 'account121',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Contact', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'contact-id',
                    'FirstName' => 'Jane',
                    'MiddleName' => '',
                    'LastName' => 'Smith',
                    'MobilePhone' => '0413688492',
                    'Birthdate' => '1990-05-05',
                    'Email' => 'johnsmith@emailaddress.com',
                    'NodifiID__c' => '1035008363700056064',
                    'AccountId' => 'account121',
                ],
            ])->andReturn([
                'id' => 'contact121',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('OpportunityContactRole', [
                'method' => 'POST',
                'body' => [
                    'OpportunityId' => 'fake-opportunity-id',
                    'ContactId' => 'contact121',
                    'IsPrimary' => true,
                    'Role' => 'Applicant',
                ],
            ])->andReturn([
                'id' => 'link121',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Opportunity/fake-opportunity-id', [
                'method' => 'PATCH',
                'body' => [
                    'AccountId' => 'account121',
                ],
            ])->andReturn([
                'id' => 'fake-opportunity-id',
                'success' => true,
            ])->once();
        });

        $application = Application::factory()->withLoan()->create();

        AddApplicationPart::make($application)
            ->add(Person::factory()->consumerIndividual()->create([
                'id' => '1035008363700056064',
            ]))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        SyncApplicationIndividuals::dispatch($application->refresh(), 'fake-opportunity-id');
    });

    it('creates the applicant and NBS if on the application', function () {
        $this->mockNodifiCrm(function (MockInterface $mock) {
            $mock->shouldReceive('sobjects')->with('Account', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'individual-account-id',
                    'Name' => 'Jane Smith',
                ],
            ])->andReturn([
                'id' => 'account121',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Contact', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'contact-id',
                    'FirstName' => 'Jane',
                    'MiddleName' => '',
                    'LastName' => 'Smith',
                    'MobilePhone' => '0413688492',
                    'Birthdate' => '1990-05-05',
                    'Email' => 'johnsmith@emailaddress.com',
                    'NodifiID__c' => '1035008363700056064',
                    'AccountId' => 'account121',
                ],
            ])->andReturn([
                'id' => 'contact121',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('OpportunityContactRole', [
                'method' => 'POST',
                'body' => [
                    'OpportunityId' => 'fake-opportunity-id',
                    'ContactId' => 'contact121',
                    'IsPrimary' => true,
                    'Role' => 'Applicant',
                ],
            ])->andReturn([
                'id' => 'link121',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Opportunity/fake-opportunity-id', [
                'method' => 'PATCH',
                'body' => [
                    'AccountId' => 'account121',
                ],
            ])->andReturn([
                'id' => 'fake-opportunity-id',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Account', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'individual-account-id',
                    'Name' => 'John Smith',
                ],
            ])->andReturn([
                'id' => 'account121',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Contact', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'contact-id',
                    'FirstName' => 'John',
                    'MiddleName' => '',
                    'LastName' => 'Smith',
                    'MobilePhone' => '0413688492',
                    'Birthdate' => '1989-01-04',
                    'Email' => 'johnsmith@emailaddress.com',
                    'NodifiID__c' => '1035008363700056065',
                    'AccountId' => 'account121',
                ],
            ])->andReturn([
                'id' => 'contact121',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('OpportunityContactRole', [
                'method' => 'POST',
                'body' => [
                    'OpportunityId' => 'fake-opportunity-id',
                    'ContactId' => 'contact121',
                    'IsPrimary' => false,
                    'Role' => 'Key Person',
                ],
            ])->andReturn([
                'id' => 'link121',
                'success' => true,
            ])->once();
        });

        $application = Application::factory()->withLoan()->create();

        AddApplicationPart::make($application)
            ->add(Person::factory()->consumerIndividual()->create([
                'id' => '1035008363700056064',
            ]))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        AddApplicationPart::make($application)
            ->add(Person::factory()->secondaryPerson()->create([
                'id' => '1035008363700056065',
                'middle_name' => '',
                'email' => 'johnsmith@emailaddress.com',
                'mobile_phone' => '0413688492',
                'date_of_birth' => Carbon::createFromDate(1989, 1, 4),
            ]))
            ->toLoan()
            ->as(Part::nonBorrowingSpouse())
            ->withPriority(2)
            ->save();

        SyncApplicationIndividuals::dispatch($application->refresh(), 'fake-opportunity-id');
    });

    it('creates two applicants if on the application', function () {
        $this->mockNodifiCrm(function (MockInterface $mock) {
            $mock->shouldReceive('sobjects')->with('Account', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'individual-account-id',
                    'Name' => 'Jane Smith',
                ],
            ])->andReturn([
                'id' => 'account121',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Contact', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'contact-id',
                    'FirstName' => 'Jane',
                    'MiddleName' => '',
                    'LastName' => 'Smith',
                    'MobilePhone' => '0413688492',
                    'Birthdate' => '1990-05-05',
                    'Email' => 'johnsmith@emailaddress.com',
                    'NodifiID__c' => '1035008363700056064',
                    'AccountId' => 'account121',
                ],
            ])->andReturn([
                'id' => 'contact121',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('OpportunityContactRole', [
                'method' => 'POST',
                'body' => [
                    'OpportunityId' => 'fake-opportunity-id',
                    'ContactId' => 'contact121',
                    'IsPrimary' => true,
                    'Role' => 'Applicant',
                ],
            ])->andReturn([
                'id' => 'link121',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Opportunity/fake-opportunity-id', [
                'method' => 'PATCH',
                'body' => [
                    'AccountId' => 'account121',
                ],
            ])->andReturn([
                'id' => 'fake-opportunity-id',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Account', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'individual-account-id',
                    'Name' => 'John Smith',
                ],
            ])->andReturn([
                'id' => 'account121',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Contact', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'contact-id',
                    'FirstName' => 'John',
                    'MiddleName' => '',
                    'LastName' => 'Smith',
                    'MobilePhone' => '0413688492',
                    'Birthdate' => '1989-01-04',
                    'Email' => 'johnsmith@emailaddress.com',
                    'NodifiID__c' => '1035008363700056065',
                    'AccountId' => 'account121',
                ],
            ])->andReturn([
                'id' => 'contact121',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('OpportunityContactRole', [
                'method' => 'POST',
                'body' => [
                    'OpportunityId' => 'fake-opportunity-id',
                    'ContactId' => 'contact121',
                    'IsPrimary' => true,
                    'Role' => 'Applicant',
                ],
            ])->andReturn([
                'id' => 'link121',
                'success' => true,
            ])->once();
        });

        $application = Application::factory()->withLoan()->create();

        AddApplicationPart::make($application)
            ->add(Person::factory()->consumerIndividual()->create([
                'id' => '1035008363700056064',
            ]))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        AddApplicationPart::make($application)
            ->add(Person::factory()->secondaryPerson()->create([
                'id' => '1035008363700056065',
                'middle_name' => '',
                'email' => 'johnsmith@emailaddress.com',
                'mobile_phone' => '0413688492',
                'date_of_birth' => Carbon::createFromDate(1989, 1, 4),
            ]))
            ->toLoan()
            ->as(Part::applicant())
            ->withPriority(2)
            ->save();

        SyncApplicationIndividuals::dispatch($application->refresh(), 'fake-opportunity-id');
    });
});
