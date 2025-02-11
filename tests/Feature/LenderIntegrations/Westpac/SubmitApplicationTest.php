<?php

namespace Tests\Feature\LenderIntegrations\Westpac;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\Requests\SubmitApplicationRequest;
use App\Lenders\Integrations\Westpac\Responses\SendApplicationRequestResponse;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Database\Seeders\Scenarios;
use Illuminate\Support\Str;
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

        $request = SubmitApplicationRequest::forSubmission($submission);
        $response = $request->send();

        $this->assertTrue($response->ok());
        $this->assertInstanceOf(SendApplicationRequestResponse::class, $response);
    }

    #[Test]
    public function it_handles_failure_with_invalid_response_xml(): void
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
        EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->fresh()->stage);
    }
}
