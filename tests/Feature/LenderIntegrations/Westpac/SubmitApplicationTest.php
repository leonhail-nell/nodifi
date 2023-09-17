<?php

namespace Tests\Feature\LenderIntegrations\Westpac;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\Requests\SubmitApplicationRequest;
use App\Lenders\Integrations\Westpac\Responses\SendApplicationRequestResponse;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Database\Seeders\Scenarios;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Facades\Saloon;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Westpac
 */
class SubmitApplicationTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (blank(config('services.westpac.url'))) {
            $this->markTestSkipped('Westpac is not configured to submit applications in this environment.');
        }
    }

    /**
     * @test
     *
     * @dataProvider submissionScenarioProvider
     *
     * @param  class-string<\Database\Seeders\Tests\Lenders\SubmissionScenarioSeeder>  $seeder
     */
    public function it_submits_application_to_westpac(string $seeder)
    {
        $application = $this->seedScenario($seeder);
        $submission = $application->lenderSubmissions()->save(
            LenderSubmission::factory()->activeLender(LenderSlug::from($application->loan->actualLender->slug))->make()
        );

        $request = SubmitApplicationRequest::forSubmission($submission);

        $response = $request->send();

        $this->assertTrue($response->ok());
        $this->assertInstanceOf(SendApplicationRequestResponse::class, $response);
    }

    /** @test */
    public function it_handles_failure_with_invalid_response_xml()
    {
        $application = $this->seedScenario(Scenarios\SoleTraderWithDealerMotorVehicleSale::class);

        Saloon::fake([
            MockResponse::make('', 500, [
                'Content-Type' => 'application/xml',
            ]),
        ]);

        $this->postJson(route('run-service', 'lender-submit'), [
            'data' => [
                'application' => $application->guid,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'message' => 'Lender Submission Failed',
            ]);

        EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->fresh()->status);
        EnumAssertions::assertSameEnum(ApplicationStage::submissionToTargetFailed(), $application->fresh()->stage);
    }

    public function submissionScenarioProvider(): array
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
}
