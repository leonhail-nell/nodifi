<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\ApplicationType;
use App\Lenders\Integrations\Westpac\Enum\Application\LenderName;
use App\Lenders\Integrations\Westpac\Enum\DealType;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use Database\Seeders\Scenarios;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class ApplicationTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /**
     * @test
     *
     * @dataProvider applicationProvider
     *
     * @param  class-string<\Database\Seeders\Tests\Lenders\SubmissionScenarioSeeder>  $seeder
     */
    public function it_correctly_maps_application(string $seeder)
    {
        $application = $this->seedScenario($seeder);

        $dto = ApplicationType::fromApplication(
            Application::firstWhere('guid', $application->guid)
        );

        $this->assertMatchesXmlSnapshot(
            // Given that UniqueIDs and References to them can change between test runs
            // we should exclude those keys from anywhere in the generated DTO array.
            $this->xmlWithoutKeys($dto->toArray(), [
                'UniqueID',
                'Reference',
                'BrokerApplicationId',
                'PartnershipReference',
            ]));
    }

    /**
     * @test
     *
     * @dataProvider dealTypeProvider
     */
    public function it_maps_deal_type_correctly(LenderName $lender, DealType $dealType)
    {
        $application = ApplicationType::make([
            'UniqueID' => 'test',
            'lenderName' => $lender,
        ]);

        $this->assertSame($dealType, $application->dealType);
    }

    /**
     * @test
     *
     * @dataProvider invalidLenderNameProvider
     */
    public function it_prevents_unsupported_application_lender_name(LenderName $lenderName)
    {
        $this->expectException(ValidationException::class);

        ApplicationType::make([
            'UniqueID' => 'test',
            'lenderName' => $lenderName->value,
        ]);
    }

    /**
     * @test
     *
     * @dataProvider validLenderNameProvider
     */
    public function it_allows_supported_application_lender_name(LenderName $lenderName)
    {
        $application = ApplicationType::make([
            'UniqueID' => 'test',
            'lenderName' => $lenderName->value,
        ]);

        $this->assertSame($lenderName, $application->lenderName);
    }

    /**
     * @test
     *
     * @dataProvider validLenderNameProvider
     * */
    public function it_resolves_the_lender_from_application_lender(LenderName $name, LenderSlug $slug)
    {
        $application = Application::factory()
            ->has(Loan::factory()->{$slug->value}())
            ->create();

        $at = ApplicationType::fromApplication($application);

        $this->assertSame($name, $at->lenderName);
    }

    public function applicationProvider(): array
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

            'Westpac - Individual Partnership - Computer Hardware - 404549' => [
                Scenarios\IndividualPartnershipWithPrivateToolsOfTradeSale::class,
            ],
        ];
    }

    public function dealTypeProvider(): iterable
    {
        yield 'Westpac' => [LenderName::Westpac, DealType::DriveXpress];
        yield 'Capital Finance' => [LenderName::CapitalFinance, DealType::RapidDecisioningMotorVehicle];
    }

    public function invalidLenderNameProvider(): iterable
    {
        yield 'Bank of Melbourne' => [LenderName::BankOfMelbourne];
        yield 'BankSA' => [LenderName::BankSA];
        yield 'St George' => [LenderName::StGeorge];
    }

    public function validLenderNameProvider(): iterable
    {
        yield 'Capital Finance' => [LenderName::CapitalFinance, LenderSlug::Capital];
        yield 'Westpac' => [LenderName::Westpac, LenderSlug::Westpac];
    }
}
