<?php

namespace Tests\Feature\Jobs\Salesforce;

use App\Http\Controllers\SalesforceDataController;
use App\Models\Application\Application;
use App\Models\Application\AssisterSubmission;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\FactoryHelpers;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\TenantedTestCase;
use App\Events\Lead\Created as LeadCreated;
use App\Models\Mail\SendMail;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Facades\SmsSender;
use Illuminate\Support\Facades\Mail;

/**
 * @group Services
 */
class LeadCompletedTest extends TenantedTestCase
{

     /**
     * @test
     * @dataProvider leadFormTypeProvider
     */
    public function it_will_push_to_salesforce_if_lead_is_created(string $formType)
    {
        SmsSender::fake();
        Mail::fake();

        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        $application = FactoryHelpers::factory('applications')->create();

        $application->leads()->save(
            FactoryHelpers::factory('leads')->state($formType)->make()
        );

        event(new LeadCreated($application->leads->first()));

        $this->assertEquals(1, $application->eventlogs()->where('event_id', 4)->count());

        $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

        tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
            
            $this->assertSame('fake-sf-Lead-id', $assisterSubmission->external_reference);

            $this->assertEqualsCanonicalizing([
                'sf-lead' => 'fake-sf-Lead-id',
                'sf-application-number' => 'fake-enquiry-number',
                'sf-frontend-submission' => 'fake-sf-Frontend_Submission__c-id',
            ],$assisterSubmission->external_data);

        });

        tap($application->fresh(), function (Application $application) {
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::applicationReview(), $application->stage);
        });

        if($formType == 'price-my-car'){
             SmsSender::assertSent([
                'mobile_number' => '0484371494',
            ]);
        }

        Mail::assertNotSent(SendMail::class);
    }

    public function leadFormTypeProvider(): iterable
    {
        yield 'Tick N Flick' => ['tick-n-flick'];
        yield 'Quick Quote' => ['quick-quote'];
        yield 'Price My Car' => ['price-my-car'];
        yield 'Start Quote' => ['start-quote'];
    }

     /**
     * @test
     */
    public function it_will_push_to_salesforce_if_scenario_is_created()
    {
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        $application = FactoryHelpers::factory('applications')->create();

        $application->leads()->save(
            FactoryHelpers::factory('leads')->state('scenario')->make()
        );

        event(new LeadCreated($application->leads->first()));

        $this->assertEquals(1, $application->eventlogs()->where('event_id', 4)->count());

        $this->assertEquals(1, $application->assisterSubmissions()->active()->count());

        tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {

            $this->assertSame('fake-sf-Case-id', $assisterSubmission->external_reference);

            $this->assertEqualsCanonicalizing([
                'sf-case' => 'fake-sf-Case-id',
                'sf-application-number' => 'fake-case-number',
                'sf-frontend-submission' => 'fake-sf-Frontend_Submission__c-id',
            ],$assisterSubmission->external_data);

        });

        tap($application->fresh(), function (Application $application) {
            $this->assertSame(null, $application->status);
            $this->assertSame(null, $application->stage);
        });
    }
}