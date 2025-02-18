<?php

declare(strict_types=1);

use App\Events\Lead\Created as LeadCreated;
use App\Http\Controllers\SalesforceDataController;
use App\Jobs\Salesforce\LeadCompleted;
use App\Jobs\Salesforce\ScenarioCompleted;
use App\Mail\SendMail;
use App\Models\Application\Application;
use App\Models\Application\AssisterSubmission;
use App\Models\Application\Event as EventModel;
use App\Models\Application\Lead;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Facades\SmsSender;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Laravel\Passport\Passport;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Services');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('will push to salesforce if lead is created', function (
    string $formType,
    ?string $target,
) {
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    $application = Application::factory()->create();

    $this
        ->withResourceType('leads')
        ->doCreate([
            'type' => 'leads',
            'attributes' => [
                'application-type' => 'Consumer - Individual',
                'form' => $formType,
                'loan-type' => 'Asset Finance',
                'lead-type' => 'Qualified',
                'finance-for-business-purposes' => 'No',
                'person-1-first-name' => 'Joy Test',
                'person-1-last-name' => 'PGATEST',
                'person-1-email' => 'joytapar@test.com.au',
                'person-1-mobile' => '0484371494',
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus(Response::HTTP_CREATED);

    $this->assertEquals(1, $application->eventlogs()->where('event_id', EventModel::where('name', 'leads.created')->value('id'))->count());
    $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

    tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
        $this->assertSame('fake-sf-Lead-id-'.$assisterSubmission->application->id, $assisterSubmission->external_reference);

        $this->assertEqualsCanonicalizing([
            'sf-lead' => 'fake-sf-Lead-id-'.$assisterSubmission->application->id,
            'sf-application-number' => 'fake-enquiry-number',
            'sf-frontend-submission' => 'fake-sf-Frontend_Submission__c-id-'.$assisterSubmission->application->id,
        ], $assisterSubmission->external_data);
    });

    tap($application->fresh(), function (Application $application) use ($target) {
        $this->assertSame(($target ? ApplicationTarget::assister() : null), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::applicationReview(), $application->stage);
    });
})->with('leadFormTypeProvider');

it('will push to salesforce if scenario is created', function () {
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    $application = Application::factory()->create();

    $this
        ->withResourceType('leads')
        ->doCreate([
            'type' => 'leads',
            'attributes' => [
                'form' => Form::scenario(),
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus(Response::HTTP_CREATED);

    $this->assertEquals(1, $application->eventlogs()->where('event_id', EventModel::where('name', 'leads.created')->value('id'))->count());

    $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

    tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
        $this->assertSame('fake-sf-Case-id-'.$assisterSubmission->application->id, $assisterSubmission->external_reference);

        $this->assertEqualsCanonicalizing([
            'sf-case' => 'fake-sf-Case-id-'.$assisterSubmission->application->id,
            'sf-application-number' => 'fake-case-number',
            'sf-frontend-submission' => 'fake-sf-Frontend_Submission__c-id-'.$assisterSubmission->application->id,
        ], $assisterSubmission->external_data);
    });

    tap($application->fresh(), function (Application $application) {
        $this->assertNull($application->status);
        $this->assertNull($application->stage);
        $this->assertNull($application->target);
    });
});

it('will dispatch the correct job if lead is created', function (string $formType) {
    Bus::fake(LeadCompleted::class);

    $application = Application::factory()->create();

    $this
        ->withResourceType('leads')
        ->doCreate([
            'type' => 'leads',
            'attributes' => [
                'form' => $formType,
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus(Response::HTTP_CREATED);

    $this->assertEquals(1, $application->eventlogs()->where('event_id', 4)->count());

    Bus::assertDispatched(LeadCompleted::class, function (LeadCompleted $job) use ($application) {
        return $job->application->is($application);
    });
})->with('leadFormTypeProvider');

it('will trigger the lead completed job', function () {
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    Bus::fake(LeadCompleted::class);

    $application = Application::factory()->create();

    $this
        ->withResourceType('leads')
        ->doCreate([
            'type' => 'leads',
            'attributes' => [
                'application-type' => '',
                'form' => Form::tickNFlick()->value,
                'loan-type' => 'Asset Finance',
                'finance-for-business-purposes' => 'No',
                'person-1-first-name' => 'Joy Test',
                'person-1-last-name' => 'PGATEST',
                'person-1-email' => 'joytapar@test.com.au',
                'person-1-mobile' => '0484371494',
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])->assertStatus(201);

    Bus::assertDispatched(LeadCompleted::class, function (LeadCompleted $job) use ($application) {
        return $job->application->is($application);
    });
});

it('will trigger the scenario completed job', function () {
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    Bus::fake(ScenarioCompleted::class);

    $application = Application::factory()->create();

    $this
        ->withResourceType('leads')
        ->doCreate([
            'type' => 'leads',
            'attributes' => [
                'form' => Form::scenario()->value,
                'description' => 'This is test description',
                'strengths' => 'This is test strengths',
                'concerns' => 'This is test concerns',
                'notes' => 'This lead is created.',
                'finance-for-business-purposes' => 'No',
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])->assertStatus(201);

    Bus::assertDispatched(ScenarioCompleted::class, function (ScenarioCompleted $job) use ($application) {
        return $job->application->is($application);
    });
});

it('will trigger lead created event', function () {
    Event::fake(LeadCreated::class);

    $application = Application::factory()->create();

    $this
        ->withResourceType('leads')
        ->doCreate([
            'type' => 'leads',
            'attributes' => [
                'application-type' => '',
                'form' => Form::tickNFlick()->value,
                'loan-type' => 'Asset Finance',
                'finance-for-business-purposes' => 'No',
                'person-1-first-name' => 'Joy Test',
                'person-1-last-name' => 'PGATEST',
                'person-1-email' => 'joytapar@test.com.au',
                'person-1-mobile' => '0484371494',
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])->assertStatus(201);

    Event::assertDispatched(LeadCreated::class, function (LeadCreated $e) use ($application) {
        return $e->eventName === 'leads.created'
            && $e->application->is($application);
    });
});

it('will send sms from specific lead form', function (string $leadForm) {
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    SmsSender::fake();
    Mail::fake();

    $application = Application::factory()->create();

    $this
        ->withResourceType('leads')
        ->doCreate([
            'type' => 'leads',
            'attributes' => [
                'application-type' => 'Consumer - Individual',
                'form' => $leadForm,
                'loan-type' => 'Asset Finance',
                'finance-for-business-purposes' => 'No',
                'person-1-first-name' => 'Joy Test',
                'person-1-last-name' => 'PGATEST',
                'person-1-email' => 'joytapar@test.com.au',
                'person-1-mobile' => '0484371494',
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])->assertStatus(201);

    SmsSender::assertSent([
        'mobile_number' => '0484371494',
    ]);

    Mail::assertNotSent(SendMail::class);
})->with('leadFormSourceProvider');

it('dispatches the job based on default assister', function (
    string $config,
    $jobClass,
) {
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    config(['tenants.nodifitestingtenant.assisters.default' => $config]);

    Bus::fake($jobClass);

    $application = Application::factory()->create();

    $this
        ->withResourceType('leads')
        ->doCreate([
            'type' => 'leads',
            'attributes' => [
                'application-type' => '',
                'form' => Form::tickNFlick()->value,
                'loan-type' => 'Asset Finance',
                'finance-for-business-purposes' => 'No',
                'person-1-first-name' => 'Joy Test',
                'person-1-last-name' => 'PGATEST',
                'person-1-email' => 'joytapar@test.com.au',
                'person-1-mobile' => '0484371494',
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])->assertStatus(201);

    Bus::assertDispatched($jobClass);
})->with('assisterProvider');

it('will expand the lead types except scenario after submitting to salesforce', function (
    string $leadType,
    int $expandedValue,
) {
    SmsSender::fake();
    Mail::fake();

    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    $application = Application::factory()->create();
    $this
        ->withoutExceptionHandling()
        ->withResourceType('leads')
        ->doCreate([
            'type' => 'leads',
            'attributes' => [
                'application-type' => 'Consumer - Individual',
                'form' => $leadType,
                'loan-type' => 'Asset Finance',
                'lead-type' => 'Qualified',
                'finance-for-business-purposes' => 'No',
                'person-1-first-name' => 'Joy Test',
                'person-1-last-name' => 'PGATEST',
                'person-1-email' => 'joytapar@test.com.au',
                'person-1-mobile' => '0484371494',
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])->assertStatus(201);

    $this->assertEquals($expandedValue, $application->leads()->first()->expanded);

    if (in_array($leadType, [Form::priceMyCar()->value, Form::leadify()->value, Form::carBuyers()->value])) {
        SmsSender::assertSent([
            'mobile_number' => '0484371494',
        ]);

        Mail::assertNotSent(SendMail::class);
    }
})->with('leadTypeAndExpandedValueProvider');

it('will push to salesforce with filenote when form is agiltity referral', function () {
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    $agilityForm = [
        'form-data' => [
            'leadonly' => 'Yes',
            'your-name' => 'John Doe',
            'your-email' => 'johndoe@test.com.au',
            'your-number' => '0484371494',
            'aggregator' => 'other',
            'state' => 'VIC',
        ],
    ];

    $application = Application::factory()->create(['meta_data' => $agilityForm]);

    $this
        ->withResourceType('leads')
        ->doCreate([
            'type' => 'leads',
            'attributes' => [
                'application-type' => 'Consumer - Individual',
                'form' => Form::agilityReferral()->value,
                'loan-type' => 'Asset Finance',
                'finance-for-business-purposes' => 'No',
                'person-1-first-name' => 'Joy Test',
                'person-1-last-name' => 'PGATEST',
                'person-1-email' => 'joytapar@test.com.au',
                'person-1-mobile' => '0484371494',
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus(Response::HTTP_CREATED);

    tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
        $this->assertEqualsCanonicalizing([
            'sf-lead' => 'fake-sf-Lead-id-'.$assisterSubmission->application->id,
            'sf-file-note' => 'Your Name: John Doe<br />Your Email: johndoe@test.com.au<br />Your Number: 0484371494<br />State: VIC<br />Aggregator: other',
            'sf-application-number' => 'fake-enquiry-number',
            'sf-frontend-submission' => 'fake-sf-Frontend_Submission__c-id-'.$assisterSubmission->application->id,
        ], $assisterSubmission->external_data);
    });
});

it('should not expand scenario lead', function () {
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    $application = Application::factory()->create();

    $this
        ->withResourceType('leads')
        ->doCreate([
            'type' => 'leads',
            'attributes' => [
                'form' => Form::scenario(),
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus(Response::HTTP_CREATED);

    tap($application->leads()->first(), function (Lead $lead) {
        $this->assertNull($lead->expanded);
    });
});

it('will not push a lead to salesforce if a referral hub is provided without assister submission enabled', function () {
    test()->mock(FakeSalesforceController::class, fn ($mock) => $mock->shouldNotReceive('fetchLead'));

    Log::spy()
        ->shouldReceive('info')
        ->with('Referral hub does not support assister submission.')
        ->once();

    $hub = ReferralHub::factory()->open()->create(['trigger_assister_submission' => false]);

    $application = Application::factory()
        ->for($hub, 'referredTo')
        ->create();

    $this
        ->withResourceType('leads')
        ->doCreate([
            'type' => 'leads',
            'attributes' => [
                'application-type' => 'Consumer - Individual',
                'form' => 'AFX Tick Flick',
                'loan-type' => 'Asset Finance',
                'lead-type' => 'Qualified',
                'finance-for-business-purposes' => 'No',
                'person-1-first-name' => 'Jake Test',
                'person-1-last-name' => 'PGATEST',
                'person-1-email' => 'jake@test.com.au',
                'person-1-mobile' => '0484371494',
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus(Response::HTTP_CREATED);
});

it('will update an existing application referredTo & referredBy if a lead has come from an external source to be visible on the AFX dashboard', function () {
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    ReferralHub::factory()->open()->create([
        'trigger_assister_submission' => true,
    ]);

    $application = Application::factory()
        ->withOwner()
        ->create();

    $this
        ->withResourceType('leads')
        ->doCreate([
            'type' => 'leads',
            'attributes' => [
                'application-type' => '',
                'form' => Form::tickNFlick()->value,
                'loan-type' => 'Asset Finance',
                'finance-for-business-purposes' => 'No',
                'person-1-first-name' => 'Quinn Ruben',
                'person-1-last-name' => 'Test',
                'person-1-email' => 'quinn@ruben.com',
                'person-1-mobile' => '0411111111',
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])->assertStatus(201);

    expect($application->refresh())
        ->referredTo->not->toBeNull()
        ->referredBy->not->toBeNull();
});

dataset('leadFormSourceProvider', function () {
    yield 'Price My Car' => ['Price My Car'];

    yield 'Leadify' => ['Leadify'];

    yield 'Car Buyers' => ['Car Buyers'];
});

dataset('assisterProvider', function () {
    return [
        'Nodifi Tick n Flick' => ['nodifi-referral-hub', LeadCompleted::class],
    ];
});

dataset('leadFormTypeProvider', function () {
    yield 'Start Quote' => ['Start Quote', null];

    yield 'Tick N Flick' => ['Tick n Flick', 'Assister'];
});

dataset('leadTypeAndExpandedValueProvider', function () {
    yield 'AFX Tick Flick' => ['AFX Tick Flick', 1];

    yield 'MyCRM Tick Flick' => ['MyCRM Tick Flick', 1];

    yield 'Tick N Flick' => ['Tick n Flick', 1];

    yield 'Price My Car' => ['Price My Car', 1];

    yield 'Leadify' => ['Leadify', 1];

    yield 'Car Buyers' => ['Car Buyers', 1];

    yield 'Dealercell' => ['Dealercell', 0];

    yield 'Agility Referral' => ['Agility Referral', 1];

    yield 'Scenario' => ['Scenario', 0];
});
