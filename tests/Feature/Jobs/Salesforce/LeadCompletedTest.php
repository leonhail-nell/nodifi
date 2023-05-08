<?php

namespace Tests\Feature\Jobs\Salesforce;

use App\Events\Lead\Created as LeadCreated;
use App\Http\Controllers\SalesforceDataController;
use App\Jobs\Salesforce\LeadCompleted;
use App\Jobs\Salesforce\Nectar\LeadCompleted as NectarLeadCompleted;
use App\Jobs\Salesforce\ScenarioCompleted;
use App\Mail\SendMail;
use App\Models\Application\Application;
use App\Models\Application\AssisterSubmission;
use App\Models\Application\Event as EventModel;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Facades\SmsSender;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Laravel\Passport\Passport;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class LeadCompletedTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();
        Passport::actingAs($this->resolveActor('admin'));
    }

    /**
     * @test
     *
     * @dataProvider leadFormTypeProvider
     */
    public function it_will_push_to_salesforce_if_lead_is_created(
        string $formType,
        ?string $target
    ): void {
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
    }

    public function leadFormTypeProvider(): iterable
    {
        yield 'Start Quote' => ['Start Quote', null];
        yield 'Tick N Flick' => ['Tick n Flick', 'Assister'];
    }

    /**
     * @test
     */
    public function it_will_push_to_salesforce_if_scenario_is_created(): void
    {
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
    }

    /**
     * @test
     *
     * @dataProvider leadFormTypeProvider
     */
    public function it_will_dispatch_the_correct_job_if_lead_is_created(string $formType): void
    {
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
    }

    /**
     * @test
     */
    public function it_will_trigger_the_lead_completed_job(): void
    {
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
    }

    /**
     * @test
     */
    public function it_will_trigger_the_scenario_completed_job(): void
    {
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
    }

    /**
     * @test
     */
    public function it_will_trigger_lead_created_event(): void
    {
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
    }

    /**
     * @test
     *
     * @dataProvider leadFormSourceProvider
     */
    public function it_will_send_sms_from_specific_lead_form(string $leadForm): void
    {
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
    }

    public function leadFormSourceProvider(): iterable
    {
        yield 'Price My Car' => ['Price My Car'];
        yield 'Leadify' => ['Leadify'];
        yield 'Car Buyers' => ['Car Buyers'];
    }

    /**
     * @test
     *
     * @dataProvider assisterProvider
     */
    public function it_dispatches_the_job_based_on_default_assister(
        string $config,
        $jobClass
    ): void {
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
    }

    public function assisterProvider(): array
    {
        return [
            'Nectar Tick n Flick' => ['nectar-referral-hub', NectarLeadCompleted::class],
            'Nodifi Tick n Flick' => ['nodifi-referral-hub', LeadCompleted::class],
        ];
    }

    /**
     * @test
     *
     * @dataProvider leadTypeAndExpandedValueProvider
     */
    public function it_will_expand_the_lead_types_except_scenario_after_submitting_to_salesforce(
        string $leadType,
        int $expandedValue
    ): void {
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
    }

    /**
     * @test
     */
    public function it_will_push_to_salesforce_with_filenote_when_form_is_agiltity_referral(): void
    {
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
    }

    /** @test */
    public function it_should_not_expand_scenario_lead(): void
    {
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
    }

    public function leadTypeAndExpandedValueProvider(): iterable
    {
        yield 'Tick N Flick' => ['Tick n Flick', 1];
        yield 'Price My Car' => ['Price My Car', 1];
        yield 'Leadify' => ['Leadify', 1];
        yield 'Car Buyers' => ['Car Buyers', 1];
        yield 'Dealercell' => ['Dealercell', 1];
        yield 'Agility Referral' => ['Agility Referral', 1];
        yield 'Scenario' => ['Scenario', 0];
    }
}
