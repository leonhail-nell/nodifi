<?php

declare(strict_types=1);

namespace Tests\Feature\NodifiCrm\Jobs;

use App\Enums\Crm;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\NodifiCRM\Jobs\SyncApplicationEntities;
use Mockery\MockInterface;
use RuntimeException;
use Tests\Concerns\MocksForrest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, MocksForrest::class)
    ->group('SalesforceNodifiCrm', 'PartTree');

describe(SyncApplicationEntities::class, function () {
    beforeEach(function () {
        config([
            'services.salesforce_nodificrm.record_types' => [
                'account' => [
                    'individual' => 'individual-account-id',
                    'organisation' => 'organisation-account-id',
                ],
                'contact' => 'contact-id',
            ],
        ]);
    });

    it('throws if application does not have suitable tree structure', function () {
        $this->mockNodifiCrm(function (MockInterface $mock) {
            $mock->shouldNotHaveBeenCalled();
        });

        $application = Application::factory()->withLoan()->create([
            'id' => 25,
            'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
        ]);

        $application->group->forceFill([
            'crm' => Crm::NodifiCRM,
        ])->save();

        SyncApplicationEntities::dispatch($application, 'fake-opportunity-id');
    })->throws(RuntimeException::class);

    it('successfully syncs an commercial application structure to NodifiCRM', function () {
        $application = Application::factory()->withLoan()->create([
            'id' => 25,
            'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
        ]);

        // Primary borrower.
        AddApplicationPart::make($application)
            ->add($applicant = Business::factory()->companyPartner()->create([
                'abn_number' => '12345678901',
                'acn_number' => '123456789',
                'registered_business_name' => 'Test Business Name',
                'business_legal_name' => null,
            ]))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        AddApplicationPart::make($application)
            ->add(Business::factory()->trust()->create([
                'abn_number' => '12345678902',
                'acn_number' => '123456788',
                'registered_business_name' => 'Child Test Business',
                'business_legal_name' => null,
            ]))
            ->to($applicant)
            ->as(Kinds\Part::partner())
            ->save();

        AddApplicationPart::make($application)
            ->add(Person::factory()->create([
                'id' => 420,
                'first_name' => 'Test',
                'middle_name' => 'Middle',
                'last_name' => 'Person',
                'date_of_birth' => '1990-01-01',
                'email' => 'test@person.com',
                'mobile_phone' => '0400000000',
            ]))
            ->to($applicant)
            ->as(Kinds\Part::partner())
            ->save();

        $application->group->forceFill([
            'crm' => Crm::NodifiCRM,
        ])->save();

        $this->mockNodifiCrm(function (MockInterface $mock) {
            $mock->shouldReceive('sobjects')->with('Account', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'organisation-account-id',
                    'EntityType__c' => 'Partnership',
                    'ABN__c' => '12345678901',
                    'ACN__c' => '123456789',
                    'Name' => 'Test Business Name',
                    'BusinessName__c' => 'Test Business Name',
                ],
            ])->andReturn([
                'id' => 'account123',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Opportunity/fake-opportunity-id', [
                'method' => 'PATCH',
                'body' => [
                    'AccountId' => 'account123',
                ],
            ])->andReturn([
                'id' => 'fake-opportunity-id',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Account_Opportunity_Role__c', [
                'method' => 'POST',
                'body' => [
                    'Opportunity__c' => 'fake-opportunity-id',
                    'Account__c' => 'account123',
                    'Role__c' => 'Applicant',
                    'Name' => 'Test Business Name',
                ],
            ])->andReturn([
                'id' => 'account-opportunity-role-1',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Account', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'organisation-account-id',
                    'EntityType__c' => 'Trust',
                    'ABN__c' => '12345678902',
                    'ACN__c' => '123456788',
                    'Name' => 'Child Test Business',
                    'BusinessName__c' => 'Child Test Business',
                ],
            ])->andReturn([
                'id' => 'account122',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Account_Opportunity_Role__c', [
                'method' => 'POST',
                'body' => [
                    'Opportunity__c' => 'fake-opportunity-id',
                    'Account__c' => 'account122',
                    'Role__c' => 'Partner',
                    'Name' => 'Child Test Business',
                ],
            ])->andReturn([
                'id' => 'account-opportunity-role-2',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Associated_Account_Role__c', [
                'method' => 'POST',
                'body' => [
                    'Master_Account__c' => 'account123',
                    'Associated_Account__c' => 'account122',
                    'Role__c' => 'Partner',
                ],
            ])->andReturn([
                'id' => 'associated-account-role-1',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Account', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'individual-account-id',
                    'Name' => 'Test Middle Person',
                ],
            ])->andReturn([
                'id' => 'account121',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Contact', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'contact-id',
                    'FirstName' => 'Test',
                    'MiddleName' => 'Middle',
                    'LastName' => 'Person',
                    'MobilePhone' => '0400000000',
                    'Birthdate' => '1990-01-01',
                    'Email' => 'test@person.com',
                    'NodifiID__c' => '420',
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

            $mock->shouldReceive('sobjects')->with('AccountContactRelation', [
                'method' => 'POST',
                'body' => [
                    'AccountId' => 'account123',
                    'ContactId' => 'contact121',
                    'IsActive' => true,
                    'Roles' => 'Partner',
                ],
            ])->andReturn([
                'id' => 'link122',
                'success' => true,
            ])->once();
        });

        SyncApplicationEntities::dispatch($application->refresh(), 'fake-opportunity-id');
    });

    it('successfully syncs an nested part tree structure to NodifiCRM', function () {
        $application = Application::factory()->withLoan()->create([
            'id' => 25,
            'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
        ]);

        // Primary borrower.
        AddApplicationPart::make($application)
            ->add($applicant = Business::factory()->companyPartner()->create([
                'abn_number' => '12345678901',
                'acn_number' => '123456789',
                'registered_business_name' => 'Test Business Name',
                'business_legal_name' => null,
            ]))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        AddApplicationPart::make($application)
            ->add($child = Business::factory()->trust()->create([
                'abn_number' => '12345678902',
                'acn_number' => '123456788',
                'registered_business_name' => 'Child Test Business',
                'business_legal_name' => null,
            ]))
            ->to($applicant)
            ->as(Kinds\Part::partner())
            ->save();

        AddApplicationPart::make($application)
            ->add($child2 = Business::factory()->commercialCompany()->create([
                'abn_number' => '12345678903',
                'acn_number' => '123456787',
                'registered_business_name' => 'Next Child Test Business',
                'business_legal_name' => null,
            ]))
            ->to($child)
            ->as(Kinds\Part::beneficialOwner())
            ->save();

        AddApplicationPart::make($application)
            ->add(Person::factory()->create([
                'id' => 420,
                'first_name' => 'Test',
                'middle_name' => 'Middle',
                'last_name' => 'Person',
                'date_of_birth' => '1990-01-01',
                'email' => 'test@person.com',
                'mobile_phone' => '0400000000',
            ]))
            ->to($child2)
            ->as(Kinds\Part::director())
            ->save();

        $application->group->forceFill([
            'crm' => Crm::NodifiCRM,
        ])->save();

        $this->mockNodifiCrm(function (MockInterface $mock) {
            $mock->shouldReceive('sobjects')->with('Account', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'organisation-account-id',
                    'EntityType__c' => 'Partnership',
                    'ABN__c' => '12345678901',
                    'ACN__c' => '123456789',
                    'Name' => 'Test Business Name',
                    'BusinessName__c' => 'Test Business Name',
                ],
            ])->andReturn([
                'id' => 'account123',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Opportunity/fake-opportunity-id', [
                'method' => 'PATCH',
                'body' => [
                    'AccountId' => 'account123',
                ],
            ])->andReturn([
                'id' => 'fake-opportunity-id',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Account_Opportunity_Role__c', [
                'method' => 'POST',
                'body' => [
                    'Opportunity__c' => 'fake-opportunity-id',
                    'Account__c' => 'account123',
                    'Role__c' => 'Applicant',
                    'Name' => 'Test Business Name',
                ],
            ])->andReturn([
                'id' => 'account-opportunity-role-1',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Account', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'organisation-account-id',
                    'EntityType__c' => 'Trust',
                    'ABN__c' => '12345678902',
                    'ACN__c' => '123456788',
                    'Name' => 'Child Test Business',
                    'BusinessName__c' => 'Child Test Business',
                ],
            ])->andReturn([
                'id' => 'account122',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Account_Opportunity_Role__c', [
                'method' => 'POST',
                'body' => [
                    'Opportunity__c' => 'fake-opportunity-id',
                    'Account__c' => 'account122',
                    'Role__c' => 'Partner',
                    'Name' => 'Child Test Business',
                ],
            ])->andReturn([
                'id' => 'account-opportunity-role-2',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Associated_Account_Role__c', [
                'method' => 'POST',
                'body' => [
                    'Master_Account__c' => 'account123',
                    'Associated_Account__c' => 'account122',
                    'Role__c' => 'Partner',
                ],
            ])->andReturn([
                'id' => 'associated-account-role-1',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Account', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'organisation-account-id',
                    'EntityType__c' => 'Company',
                    'ABN__c' => '12345678903',
                    'ACN__c' => '123456787',
                    'Name' => 'Next Child Test Business',
                    'BusinessName__c' => 'Next Child Test Business',
                ],
            ])->andReturn([
                'id' => 'account121',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Account_Opportunity_Role__c', [
                'method' => 'POST',
                'body' => [
                    'Opportunity__c' => 'fake-opportunity-id',
                    'Account__c' => 'account121',
                    'Role__c' => 'Beneficial Owner',
                    'Name' => 'Next Child Test Business',
                ],
            ])->andReturn([
                'id' => 'account-opportunity-role-2',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Associated_Account_Role__c', [
                'method' => 'POST',
                'body' => [
                    'Master_Account__c' => 'account122',
                    'Associated_Account__c' => 'account121',
                    'Role__c' => 'Beneficial Owner',
                ],
            ])->andReturn([
                'id' => 'associated-account-role-1',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Account', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'individual-account-id',
                    'Name' => 'Test Middle Person',
                ],
            ])->andReturn([
                'id' => 'account120',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Contact', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'contact-id',
                    'FirstName' => 'Test',
                    'MiddleName' => 'Middle',
                    'LastName' => 'Person',
                    'MobilePhone' => '0400000000',
                    'Birthdate' => '1990-01-01',
                    'Email' => 'test@person.com',
                    'NodifiID__c' => '420',
                    'AccountId' => 'account120',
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

            $mock->shouldReceive('sobjects')->with('AccountContactRelation', [
                'method' => 'POST',
                'body' => [
                    'AccountId' => 'account121',
                    'ContactId' => 'contact121',
                    'IsActive' => true,
                    'Roles' => 'Director',
                ],
            ])->andReturn([
                'id' => 'link122',
                'success' => true,
            ])->once();
        });

        SyncApplicationEntities::dispatch($application->refresh(), 'fake-opportunity-id');
    });

    it('successfully syncs a business entity without name set', function () {
        $application = Application::factory()->withLoan()->create([
            'id' => 25,
            'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
        ]);

        // Primary borrower.
        AddApplicationPart::make($application)
            ->add($applicant = Business::factory()->companyPartner()->create([
                'abn_number' => '12345678901',
                'acn_number' => '123456789',
                'registered_business_name' => null,
                'business_legal_name' => null,
                'id' => 123456789,
            ]))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        AddApplicationPart::make($application)
            ->add(Business::factory()->trust()->create([
                'abn_number' => '12345678902',
                'acn_number' => '123456788',
                'registered_business_name' => null,
                'business_legal_name' => null,
                'id' => 123456799,
            ]))
            ->to($applicant)
            ->as(Kinds\Part::partner())
            ->save();

        AddApplicationPart::make($application)
            ->add(Person::factory()->create([
                'id' => 420,
                'first_name' => 'Test',
                'middle_name' => 'Middle',
                'last_name' => 'Person',
                'date_of_birth' => '1990-01-01',
                'email' => 'test@person.com',
                'mobile_phone' => '0400000000',
            ]))
            ->to($applicant)
            ->as(Kinds\Part::partner())
            ->save();

        $application->group->forceFill([
            'crm' => Crm::NodifiCRM,
        ])->save();

        $this->mockNodifiCrm(function (MockInterface $mock) {
            $mock->shouldReceive('sobjects')->with('Account', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'organisation-account-id',
                    'EntityType__c' => 'Partnership',
                    'ABN__c' => '12345678901',
                    'ACN__c' => '123456789',
                    'Name' => 'Business 123456789',
                    'BusinessName__c' => 'Business 123456789',
                ],
            ])->andReturn([
                'id' => 'account123',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Opportunity/fake-opportunity-id', [
                'method' => 'PATCH',
                'body' => [
                    'AccountId' => 'account123',
                ],
            ])->andReturn([
                'id' => 'fake-opportunity-id',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Account_Opportunity_Role__c', [
                'method' => 'POST',
                'body' => [
                    'Opportunity__c' => 'fake-opportunity-id',
                    'Account__c' => 'account123',
                    'Role__c' => 'Applicant',
                    'Name' => 'Business 123456789',
                ],
            ])->andReturn([
                'id' => 'account-opportunity-role-1',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Account', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'organisation-account-id',
                    'EntityType__c' => 'Trust',
                    'ABN__c' => '12345678902',
                    'ACN__c' => '123456788',
                    'Name' => 'Business 123456799',
                    'BusinessName__c' => 'Business 123456799',
                ],
            ])->andReturn([
                'id' => 'account122',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Account_Opportunity_Role__c', [
                'method' => 'POST',
                'body' => [
                    'Opportunity__c' => 'fake-opportunity-id',
                    'Account__c' => 'account122',
                    'Role__c' => 'Partner',
                    'Name' => 'Business 123456799',
                ],
            ])->andReturn([
                'id' => 'account-opportunity-role-2',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Associated_Account_Role__c', [
                'method' => 'POST',
                'body' => [
                    'Master_Account__c' => 'account123',
                    'Associated_Account__c' => 'account122',
                    'Role__c' => 'Partner',
                ],
            ])->andReturn([
                'id' => 'associated-account-role-1',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Account', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'individual-account-id',
                    'Name' => 'Test Middle Person',
                ],
            ])->andReturn([
                'id' => 'account121',
                'success' => true,
            ])->once();

            $mock->shouldReceive('sobjects')->with('Contact', [
                'method' => 'POST',
                'body' => [
                    'RecordTypeId' => 'contact-id',
                    'FirstName' => 'Test',
                    'MiddleName' => 'Middle',
                    'LastName' => 'Person',
                    'MobilePhone' => '0400000000',
                    'Birthdate' => '1990-01-01',
                    'Email' => 'test@person.com',
                    'NodifiID__c' => '420',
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

            $mock->shouldReceive('sobjects')->with('AccountContactRelation', [
                'method' => 'POST',
                'body' => [
                    'AccountId' => 'account123',
                    'ContactId' => 'contact121',
                    'IsActive' => true,
                    'Roles' => 'Partner',
                ],
            ])->andReturn([
                'id' => 'link122',
                'success' => true,
            ])->once();
        });

        SyncApplicationEntities::dispatch($application->refresh(), 'fake-opportunity-id');
    });
});
