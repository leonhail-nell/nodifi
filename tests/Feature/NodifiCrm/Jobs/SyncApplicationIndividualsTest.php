<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\NodifiCRM\Jobs\SyncApplicationIndividuals;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TenantedTestCase;

use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class)
    ->group('SalesforceNodifiCrm');

describe(SyncApplicationIndividuals::class, function () {
    beforeEach(function () {
        config([
            'services.salesforce.instances.nodificrm.record_types' => [
                'account' => [
                    'individual' => 'individual-account-id',
                ],
                'contact' => 'contact-id',
            ],
        ]);
    });

    it('throws if can not find primary applicant', function () {
        withoutExceptionHandling();

        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        ]);

        $application = Application::factory()->create();
        SyncApplicationIndividuals::dispatch($application, 'fake-opportunity-id');
    })->throws(RuntimeException::class, 'No Primary Applicant found');

    it('creates the applicant for single applicant', function () {
        Saloon::fake([
            new SalesforceFixture('salesforce/user/auth'),
            // Account creation for primary applicant
            MockResponse::make([
                'id' => 'account121',
                'success' => true,
            ]),
            // Contact creation for primary applicant
            MockResponse::make([
                'id' => 'contact121',
                'success' => true,
            ]),
            // OpportunityContactRole for primary applicant
            MockResponse::make([
                'id' => 'link121',
                'success' => true,
            ]),
            MockResponse::make([
                'id' => 'fake-opportunity-id',
                'success' => true,
            ]),
        ]);

        $application = Application::factory()->withLoan()->create();

        AddApplicationPart::make($application)
            ->add(Person::factory()->consumerIndividual()->create([
                'id' => '1035008363700056064',
            ]))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        Log::shouldReceive('info')->with('Syncing Individual Account from Application', Mockery::any())->once();
        Log::shouldReceive('info')->with('Syncing Individual Contact from Application', Mockery::any())->once();

        SyncApplicationIndividuals::dispatch($application->refresh(), 'fake-opportunity-id');
    });

    it('creates the applicant and NBS if on the application', function () {
        Saloon::fake([
            new SalesforceFixture('salesforce/user/auth'),
            // Account creation for primary applicant
            MockResponse::make([
                'id' => 'account121',
                'success' => true,
            ]),
            // Contact creation for primary applicant
            MockResponse::make([
                'id' => 'contact121',
                'success' => true,
            ]),
            // OpportunityContactRole for primary applicant
            MockResponse::make([
                'id' => 'link121',
                'success' => true,
            ]),
            // Account creation for non-borrowing spouse
            MockResponse::make([
                'id' => 'account121',
                'success' => true,
            ]),
            // Contact creation for non-borrowing spouse
            MockResponse::make([
                'id' => 'contact121',
                'success' => true,
            ]),
            // OpportunityContactRole for non-borrowing spouse
            MockResponse::make([
                'id' => 'link121',
                'success' => true,
            ]),
            MockResponse::make([
                'id' => 'fake-opportunity-id',
                'success' => true,
            ]),
        ]);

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

        Log::shouldReceive('info')->with('Syncing Individual Account from Application', Mockery::any())->twice();
        Log::shouldReceive('info')->with('Syncing Individual Contact from Application', Mockery::any())->twice();

        SyncApplicationIndividuals::dispatch($application->refresh(), 'fake-opportunity-id');
    });

    it('creates two applicants if on the application', function () {
        Saloon::fake([
            new SalesforceFixture('salesforce/user/auth'),
            // Account creation for primary applicant
            MockResponse::make([
                'id' => 'account121',
                'success' => true,
            ]),
            // Contact creation for primary applicant
            MockResponse::make([
                'id' => 'contact121',
                'success' => true,
            ]),
            // OpportunityContactRole for primary applicant
            MockResponse::make([
                'id' => 'link121',
                'success' => true,
            ]),
            // Account creation for secondary applicant
            MockResponse::make([
                'id' => 'account121',
                'success' => true,
            ]),
            // Contact creation for secondary applicant
            MockResponse::make([
                'id' => 'contact121',
                'success' => true,
            ]),
            // OpportunityContactRole for secondary applicant
            MockResponse::make([
                'id' => 'link121',
                'success' => true,
            ]),
            MockResponse::make([
                'id' => 'fake-opportunity-id',
                'success' => true,
            ]),
        ]);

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

        Log::shouldReceive('info')->with('Syncing Individual Account from Application', Mockery::any())->twice();
        Log::shouldReceive('info')->with('Syncing Individual Contact from Application', Mockery::any())->twice();

        SyncApplicationIndividuals::dispatch($application->refresh(), 'fake-opportunity-id');
    });
});
