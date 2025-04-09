<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\ApplicationType;
use App\Lenders\Integrations\Westpac\Enum\Application\LenderName;
use App\Lenders\Integrations\Westpac\Enum\DealType;
use App\Lenders\Integrations\Westpac\Enum\FinancedGoodType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use Database\Seeders\Scenarios;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps application', function (string $seeder) {
    $application = $this->seedScenario($seeder);

    $dto = ApplicationType::fromApplication(
        Application::firstWhere('guid', $application->guid)
    );

    expect(
        // Given that UniqueIDs and References to them can change between test runs
        // we should exclude those keys from anywhere in the generated DTO array.
        $this->xmlWithoutKeys($dto->toArray(), [
            'UniqueID',
            'Reference',
            'BrokerApplicationId',
            'PartnershipReference',
        ]))->toMatchSnapshot();
})->with('applicationProvider');

it('maps deal type correctly', function (LenderName $lender, DealType $dealType) {
    $application = ApplicationType::make([
        'UniqueID' => 'test',
        'lenderName' => $lender,
    ]);

    expect($application->dealType)->toBe($dealType);
})->with([
    'Westpac' => [LenderName::Westpac, DealType::DriveXpress],
    'Capital Finance' => [LenderName::CapitalFinance, DealType::RapidDecisioningMotorVehicle],
]);

it('prevents unsupported application lender name', function (LenderName $lenderName) {
    $this->expectException(ValidationException::class);

    ApplicationType::make([
        'UniqueID' => 'test',
        'lenderName' => $lenderName->value,
    ]);
})->with([
    'Bank of Melbourne' => [LenderName::BankOfMelbourne],
    'BankSA' => [LenderName::BankSA],
    'St George' => [LenderName::StGeorge],
]);

it('allows supported application lender name', function (LenderName $lenderName) {
    $application = ApplicationType::make([
        'UniqueID' => 'test',
        'lenderName' => $lenderName->value,
    ]);

    expect($application->lenderName)->toBe($lenderName);
})->with('validLenderNameProvider');

it('resolves the lender from application lender', function (LenderName $name, LenderSlug $slug) {
    $application = Application::factory()
        ->has(Loan::factory()->{$slug->value}())
        ->create();

    $at = ApplicationType::fromApplication($application);

    expect($at->lenderName)->toBe($name);
})->with('validLenderNameProvider');

it('ignores orphaned people and businesss', function (string $seeder) {
    $application = $this->seedScenario($seeder);

    $application->people()->saveMany(Person::factory()->count(5)->make(['first_name' => 'Orphan']));
    $application->businesses()->saveMany(Business::factory()->count(5)->make(['business_legal_name' => 'Orphan', 'kind_id' => '5-2']));
    $application->refresh();

    $dto = ApplicationType::fromApplication($application);

    expect(collect($dto->personApplicants->personApplicant)->pluck('personName.firstName'))->not->toContain('Orphan');
    expect(collect($dto->companyApplicants->companyApplicant)->pluck('companyName.businessName'))->not->toContain('Orphan');
})->with('applicationProvider');

it('excludes policy purchase', function () {
    $application = Application::factory()
        ->has(Loan::factory()->westpac())
        ->create();

    $application->purchases()->save(
        Purchase::factory()->insurance()->create()
    );

    $application->purchases()->save(
        Purchase::factory()->motorVehicle()->create()
    );

    expect(ApplicationType::fromApplication($application)->financedGoods->motorVehicles)
        ->motorVehicle->toHaveCount(1)
        ->motorVehicle->{0}->financedGoodType->toBe(FinancedGoodType::MotorVehicleAndTransport);
});

dataset('applicationProvider', function () {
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
});

dataset('validLenderNameProvider', function () {
    yield 'Capital Finance' => [LenderName::CapitalFinance, LenderSlug::Capital];

    yield 'Westpac' => [LenderName::Westpac, LenderSlug::Westpac];
});
