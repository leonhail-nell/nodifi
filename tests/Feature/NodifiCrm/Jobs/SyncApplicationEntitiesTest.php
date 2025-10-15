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
use Illuminate\Support\Facades\Log;
use Mockery;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use RuntimeException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('SalesforceNodifiCrm', 'PartTree');

describe(SyncApplicationEntities::class, function () {
    beforeEach(function () {
        config([
            'services.salesforce.instances.nodificrm.record_types' => [
                'account' => [
                    'individual' => 'individual-account-id',
                    'organisation' => 'organisation-account-id',
                ],
                'contact' => 'contact-id',
            ],
        ]);
    });

    it('throws if application does not have suitable tree structure', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        ]);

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
        Saloon::fake([
            new SalesforceFixture('salesforce/user/auth'),
            // Account creation for primary business
            MockResponse::make([
                'id' => 'account123',
                'success' => true,
            ]),
            // Account_Opportunity_Role__c creation for primary business
            MockResponse::make([
                'id' => 'account-opportunity-role-1',
                'success' => true,
            ]),
            // Account creation for child business
            MockResponse::make([
                'id' => 'account122',
                'success' => true,
            ]),
            // Account_Opportunity_Role__c creation for child business
            MockResponse::make([
                'id' => 'account-opportunity-role-2',
                'success' => true,
            ]),
            // Associated_Account_Role__c creation
            MockResponse::make([
                'id' => 'associated-account-role-1',
                'success' => true,
            ]),
            // Account creation for individual
            MockResponse::make([
                'id' => 'account121',
                'success' => true,
            ]),
            // Contact creation
            MockResponse::make([
                'id' => 'contact121',
                'success' => true,
            ]),
            // OpportunityContactRole creation
            MockResponse::make([
                'id' => 'link121',
                'success' => true,
            ]),
            // AccountContactRelation creation
            MockResponse::make([
                'id' => 'link122',
                'success' => true,
            ]),
            MockResponse::make([
                'id' => 'fake-opportunity-id',
                'success' => true,
            ]),
        ]);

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

        Log::shouldReceive('info')->with('Syncing Organisation Account from Application', Mockery::any())->twice();
        Log::shouldReceive('info')->with('Syncing Individual Account from Application', Mockery::any())->once();
        Log::shouldReceive('info')->with('Syncing Individual Contact from Application', Mockery::any())->once();
        Log::shouldReceive('info')->with('Syncing Account Contact Relation', Mockery::any())->once();

        SyncApplicationEntities::dispatch($application->refresh(), 'fake-opportunity-id');
    });

    it('successfully syncs an nested part tree structure to NodifiCRM', function () {
        Saloon::fake([
            new SalesforceFixture('salesforce/user/auth'),
            // Account creation for primary business
            MockResponse::make([
                'id' => 'account123',
                'success' => true,
            ]),
            // Account_Opportunity_Role__c creation for primary business
            MockResponse::make([
                'id' => 'account-opportunity-role-1',
                'success' => true,
            ]),
            // Account creation for child business
            MockResponse::make([
                'id' => 'account122',
                'success' => true,
            ]),
            // Account_Opportunity_Role__c creation for child business
            MockResponse::make([
                'id' => 'account-opportunity-role-2',
                'success' => true,
            ]),
            // Associated_Account_Role__c creation
            MockResponse::make([
                'id' => 'associated-account-role-1',
                'success' => true,
            ]),
            // Account creation for second child business
            MockResponse::make([
                'id' => 'account121',
                'success' => true,
            ]),
            // Account_Opportunity_Role__c creation for second child business
            MockResponse::make([
                'id' => 'account-opportunity-role-2',
                'success' => true,
            ]),
            // Associated_Account_Role__c creation for second child
            MockResponse::make([
                'id' => 'associated-account-role-1',
                'success' => true,
            ]),
            // Account creation for individual
            MockResponse::make([
                'id' => 'account120',
                'success' => true,
            ]),
            // Contact creation
            MockResponse::make([
                'id' => 'contact121',
                'success' => true,
            ]),
            // OpportunityContactRole creation
            MockResponse::make([
                'id' => 'link121',
                'success' => true,
            ]),
            // AccountContactRelation creation
            MockResponse::make([
                'id' => 'link122',
                'success' => true,
            ]),
            MockResponse::make([
                'id' => 'fake-opportunity-id',
                'success' => true,
            ]),
        ]);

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

        Log::shouldReceive('info')->with('Syncing Organisation Account from Application', Mockery::any())->times(3);
        Log::shouldReceive('info')->with('Syncing Individual Account from Application', Mockery::any())->once();
        Log::shouldReceive('info')->with('Syncing Individual Contact from Application', Mockery::any())->once();
        Log::shouldReceive('info')->with('Syncing Account Contact Relation', Mockery::any())->once();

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

        Saloon::fake([
            new SalesforceFixture('salesforce/user/auth'),
            // Account creation for primary business (Partnership)
            MockResponse::make([
                'id' => 'account123',
                'success' => true,
            ]),
            // Account_Opportunity_Role__c for primary business
            MockResponse::make([
                'id' => 'account-opportunity-role-1',
                'success' => true,
            ]),
            // Account creation for partner business (Trust)
            MockResponse::make([
                'id' => 'account122',
                'success' => true,
            ]),
            // Account_Opportunity_Role__c for partner business
            MockResponse::make([
                'id' => 'account-opportunity-role-2',
                'success' => true,
            ]),
            // Associated_Account_Role__c linking the accounts
            MockResponse::make([
                'id' => 'associated-account-role-1',
                'success' => true,
            ]),
            // Individual account creation for person
            MockResponse::make([
                'id' => 'account121',
                'success' => true,
            ]),
            // Contact creation for person
            MockResponse::make([
                'id' => 'contact121',
                'success' => true,
            ]),
            // OpportunityContactRole for person
            MockResponse::make([
                'id' => 'link121',
                'success' => true,
            ]),
            // AccountContactRelation for person to primary business
            MockResponse::make([
                'id' => 'link122',
                'success' => true,
            ]),
            MockResponse::make([
                'id' => 'fake-opportunity-id',
                'success' => true,
            ]),
        ]);

        Log::shouldReceive('info')->with('Syncing Organisation Account from Application', Mockery::any())->twice();
        Log::shouldReceive('info')->with('Syncing Individual Account from Application', Mockery::any())->once();
        Log::shouldReceive('info')->with('Syncing Individual Contact from Application', Mockery::any())->once();
        Log::shouldReceive('info')->with('Syncing Account Contact Relation', Mockery::any())->once();

        SyncApplicationEntities::dispatch($application->refresh(), 'fake-opportunity-id');
    });
});
