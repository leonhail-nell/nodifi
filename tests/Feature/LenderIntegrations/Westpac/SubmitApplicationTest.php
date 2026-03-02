<?php

namespace Tests\Feature\LenderIntegrations\Westpac;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\Credentials\Westpac;
use App\Lenders\Integrations\Westpac\Requests\SubmitApplicationRequest;
use App\Lenders\Integrations\Westpac\Responses\SendApplicationRequestResponse;
use App\Lenders\Integrations\Westpac\SubmitApplication;
use App\Models\Application\Connector;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Services\LenderSubmitService;
use Database\Seeders\Scenarios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

#[Group('Lenders')]
#[Group('Lenders-Westpac')]
class SubmitApplicationTest extends TenantedTestCase
{
    public static function submissionScenarioProvider(): array
    {
        return [
            // Capital submissions
            'Capital - Sole Trader - Motor Vehicle - 404533' => [
                Scenarios\SoleTraderWithDealerMotorVehicleSale::class,
            ],

            'Capital - Company Trustee - Industrial Bending Machine' => [
                Scenarios\CompanyTrusteeApplicantWithAnIndustrialBendingMachine::class,
            ],

            'Capital - Individual Trustee - Yellow Goods' => [
                Scenarios\IndividualTrusteeWithYellowGoods::class,
            ],

            'Capital - Company Trustee - Motor Vehicle' => [
                Scenarios\TrustApplicantWithPrivateMotorVehicle::class,
            ],

            // Westpac submissions
            'Westpac - Company - Motor Vehicle - 399988' => [
                Scenarios\CompanyWithPrivateMotorVehicleSale::class,
            ],

            'Westpac - Self Employed Partnership - Computer Hardware - 404549' => [
                Scenarios\IndividualPartnershipWithPrivateToolsOfTradeSale::class,
            ],
        ];
    }

    /**
     * @param  class-string<\Database\Seeders\Tests\Lenders\SubmissionScenarioSeeder>  $seeder
     */
    #[DataProvider('submissionScenarioProvider')]
    #[Test]
    public function it_submits_application_to_westpac(string $seeder): void
    {
        Saloon::fake([
            SubmitApplicationRequest::class => MockResponse::fixture(
                'it_submits_application_to_westpac_'.Str::of($seeder)->classBasename()->snake()->toString()
            ),
        ]);

        $application = $this->seedScenario($seeder);
        $submission = $application->lenderSubmissions()->save(
            LenderSubmission::factory()->activeLender(LenderSlug::from($application->loan->actualLender->slug))->make()
        );

        $request = SubmitApplicationRequest::forSubmission(
            submission: $submission,
            submitAs: $application->owner,
        );

        $response = $request->send();

        $this->assertTrue($response->ok());
        $this->assertInstanceOf(SendApplicationRequestResponse::class, $response);
    }

    #[Test]
    public function it_builds_a_request_when_submitting_for_oneself()
    {
        $application = $this->seedScenario(Scenarios\CompanyWithPrivateMotorVehicleSale::class);
        $user = $this->resolveActor('user');

        $connector = Connector::factory()
            ->active()
            ->westpac()
            ->create([
                'owner_user_id' => $user->id,
                'settings' => Westpac::make([
                    'client-id' => 'user.westpac',
                    'client-password' => 'user.password',
                    'user-id' => 'user.westpac',
                ]),
            ]);

        $application
            ->owner()
            ->associate($user)
            ->save();

        $application
            ->group()
            ->associate($user->defaultGroup)
            ->save();

        $submission = $application
            ->lenderSubmissions()
            ->save(LenderSubmission::factory()
                ->activeLender(LenderSlug::from($application->loan->actualLender->slug))
                ->make()
            );

        $request = SubmitApplicationRequest::forSubmission(
            submission: $submission,
            submitAs: $user,
        );

        expect($request->defaultData())
            ->{'ns:SendApplicationRequest'}->{'ns:request'}->{'ns:ClientId'}->toBe('user.westpac')
            ->{'ns:SendApplicationRequest'}->{'ns:request'}->{'ns:ClientPassword'}->toBe('user.password')
            ->{'ns:SendApplicationRequest'}->{'ns:request'}->{'ns:UserId'}->toBe('user.westpac')
            ->{'ns:SendApplicationRequest'}->{'ns:request'}->{'ns:ApplicationOwnerId'}->toBeNull();
    }

    #[Test]
    public function it_builds_a_request_when_submitting_on_behalf_of_user()
    {
        $application = $this->seedScenario(Scenarios\CompanyWithPrivateMotorVehicleSale::class);
        $user = $this->resolveActor('user');
        $supportUser = $this->resolveActor('group_app_manager');

        $connector = Connector::factory()
            ->active()
            ->westpac()
            ->create([
                'owner_user_id' => $user->id,
                'settings' => Westpac::make([
                    'client-id' => 'user.westpac',
                    'client-password' => 'user.password',
                    'user-id' => 'user.westpac',
                ]),
            ]);

        $supportConnector = Connector::factory()
            ->active()
            ->westpac()
            ->create([
                'owner_user_id' => $supportUser->id,
                'settings' => Westpac::make([
                    'client-id' => 'manager.westpac',
                    'client-password' => 'manager.password',
                    'user-id' => 'manager.westpac',
                ]),
            ]);

        $application
            ->owner()
            ->associate($user)
            ->save();

        $application
            ->group()
            ->associate($user->defaultGroup)
            ->save();

        $submission = $application
            ->lenderSubmissions()
            ->save(LenderSubmission::factory()
                ->activeLender(LenderSlug::from($application->loan->actualLender->slug))
                ->make()
            );

        $request = SubmitApplicationRequest::forSubmission(
            submission: $submission,
            submitAs: $supportUser,
        );

        expect($request->defaultData())
            ->{'ns:SendApplicationRequest'}->{'ns:request'}->{'ns:ClientId'}->toBe('manager.westpac')
            ->{'ns:SendApplicationRequest'}->{'ns:request'}->{'ns:ClientPassword'}->toBe('manager.password')
            ->{'ns:SendApplicationRequest'}->{'ns:request'}->{'ns:UserId'}->toBe('user.westpac')
            ->{'ns:SendApplicationRequest'}->{'ns:request'}->{'ns:ApplicationOwnerId'}->toBe('user.westpac');
    }

    #[Test]
    public function it_builds_a_request_when_submitting_assister_app_using_owner_credentials()
    {
        $application = $this->seedScenario(Scenarios\CompanyWithPrivateMotorVehicleSale::class);
        $user = $this->resolveActor('user');
        $supportUser = $this->resolveActor('group_app_manager');

        $application->forceFill([
            'target' => ApplicationTarget::assister()->value,
        ])->save();

        $application->loan->update([
            'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Capital)->id,
        ]);

        Connector::factory()
            ->active()
            ->capital()
            ->create([
                'owner_user_id' => $user->id,
                'settings' => Westpac::make([
                    'client-id' => 'user.westpac',
                    'client-password' => 'user.password',
                    'user-id' => 'user.westpac',
                ]),
            ]);

        $application
            ->owner()
            ->associate($user)
            ->save();

        $application
            ->group()
            ->associate($user->defaultGroup)
            ->save();

        $submission = $application
            ->lenderSubmissions()
            ->save(LenderSubmission::factory()
                ->activeLender(LenderSlug::from($application->loan->actualLender->slug))
                ->make()
            );

        // Ensure we can instantiate the submission class.
        App::make(SubmitApplication::class, [
            'application' => $application,
            'authenticatedUser' => $supportUser,
            'lenderSubmission' => $submission,
        ]);

        $request = SubmitApplicationRequest::forSubmission(
            submission: $submission,
            submitAs: $supportUser,
        );

        expect($request->defaultData())
            ->{'ns:SendApplicationRequest'}->{'ns:request'}->{'ns:ClientId'}->toBe('user.westpac')
            ->{'ns:SendApplicationRequest'}->{'ns:request'}->{'ns:ClientPassword'}->toBe('user.password')
            ->{'ns:SendApplicationRequest'}->{'ns:request'}->{'ns:UserId'}->toBe('user.westpac')
            ->{'ns:SendApplicationRequest'}->{'ns:request'}->{'ns:ApplicationOwnerId'}->toBeNull();
    }

    #[Test]
    public function it_handles_failure_with_invalid_response_xml(): void
    {
        $admin = $this->resolveActor('admin');
        Passport::actingAs($admin);

        $application = $this->seedScenario(Scenarios\SoleTraderWithDealerMotorVehicleSale::class);

        Saloon::fake([
            MockResponse::make('', 500, [
                'Content-Type' => 'application/xml',
            ]),
        ]);

        $request = Request::create('/');
        $request->setUserResolver(fn () => $admin);

        LenderSubmitService::$routeName = 'lender-submit';
        LenderSubmitService::$request = $request;

        $service = new LenderSubmitService([
            'data' => [
                'application' => $application->guid,
            ],
        ], false);

        $service->run();

        $this->assertSame(200, $service->responseStatus);
        $this->assertSame('Lender Submission Failed', (string) ($service->responseData['message'] ?? ''));

        EnumAssertions::assertSameEnum(ApplicationStatus::new(), $application->fresh()->status);
        EnumAssertions::assertSameEnum(ApplicationStage::new(), $application->fresh()->stage);
    }
}
