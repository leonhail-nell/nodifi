<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\AgriculturalType;
use App\Lenders\Integrations\Westpac\DataTransferObjects\EarthMovingFinancedGoodType;
use App\Lenders\Integrations\Westpac\DataTransferObjects\FinancedGoodsType;
use App\Lenders\Integrations\Westpac\DataTransferObjects\GeneralPlantEquipmentType;
use App\Lenders\Integrations\Westpac\DataTransferObjects\ITandAVFinancedGoodType;
use App\Lenders\Integrations\Westpac\DataTransferObjects\MaterialHandlingFinancedGoodType;
use App\Lenders\Integrations\Westpac\DataTransferObjects\MedicalFinancedGoodType;
use App\Lenders\Integrations\Westpac\DataTransferObjects\MotorVehicleType;
use App\Lenders\Integrations\Westpac\DataTransferObjects\OfficeEquipmentFinancedGoodType;
use App\Lenders\Integrations\Westpac\DataTransferObjects\OtherFinancedGoodType;
use App\Models\Application\Application;
use App\Models\Application as Models;
use App\Nodifi\ModelStore;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps financed goods', function () {
    $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

    $dto = FinancedGoodsType::fromPurchases($application->purchases);

    expect($dto->motorVehicles->motorVehicle)->toHaveCount(1);
    expect($dto->motorVehicles->motorVehicle[0]->UniqueID)->toBe(ModelStore::get($application->purchases->first()));

    expect(
        $this->xmlWithoutKeys($dto->toArray(), ['UniqueID', 'Reference'])
    )->toMatchSnapshot();
});

it('maps supported financed good types', function (callable $factory, string $group, string $key, string $financedGoodType) {
    /** @var Application */
    $application = Application::factory()
        ->has(Models\Loan::factory())
        ->has($factory())
        ->create();

    $dto = FinancedGoodsType::fromPurchases($application->purchases);

    expect($dto->{$group}->{$key}[0])->toBeInstanceOf($financedGoodType);
    expect($dto->{$group}->{$key}[0]->UniqueID)->toBe(ModelStore::get($application->purchases->first()));
})->with('financedGoodsTypeProvider');

dataset('financedGoodsTypeProvider', function () {
    return [
        'Motor Vehicle' => [
            fn () => Models\Purchase::factory()->motorVehicle(),
            'motorVehicles',
            'motorVehicle',
            MotorVehicleType::class,
        ],
        'Motor Vehicle - Rigid Truck' => [
            fn () => Models\Purchase::factory()->rigidTruck45t(),
            'motorVehicles',
            'motorVehicle',
            MotorVehicleType::class,
        ],
        'Motor Vehicle - Light Trailer' => [
            fn () => Models\Purchase::factory()->lightTrailer(),
            'motorVehicles',
            'motorVehicle',
            MotorVehicleType::class,
        ],
        'Materials, Handling, and Lifting' => [
            fn () => Models\Purchase::factory()->crane(),
            'materialHandlingFinancedGoods',
            'materialHandlingFinancedGood',
            MaterialHandlingFinancedGoodType::class,
        ],
        'Earth Moving, Mining, and Construction' => [
            fn () => Models\Purchase::factory()->primeMover(),
            'earthMovingFinancedGoods',
            'earthMovingFinancedGood',
            EarthMovingFinancedGoodType::class,
        ],
        'Agricultural' => [
            fn () => Models\Purchase::factory()->agriculturalMachinery(),
            'agriculturals',
            'agricultural',
            AgriculturalType::class,
        ],
        'IT and AV' => [
            fn () => Models\Purchase::factory()->computerHardware(),
            'ITandAVFinancedGoods',
            'ITandAVFinancedGood',
            ITandAVFinancedGoodType::class,
        ],
        'General Plant Equipment' => [
            fn () => Models\Purchase::factory()->industrialPlant(),
            'generalPlantEquipments',
            'generalPlantEquipment',
            GeneralPlantEquipmentType::class,
        ],
        'Medical' => [
            fn () => Models\Purchase::factory()->medicalEquipment(),
            'medicalFinancedGoods',
            'medicalFinancedGood',
            MedicalFinancedGoodType::class,
        ],
        'Office Equipment' => [
            fn () => Models\Purchase::factory()->officeEquipment(),
            'officeEquipmentFinancedGoods',
            'officeEquipmentFinancedGood',
            OfficeEquipmentFinancedGoodType::class,
        ],
        'Other' => [
            fn () => Models\Purchase::factory()->otherNotListed(),
            'otherFinancedGoods',
            'otherFinancedGood',
            OtherFinancedGoodType::class,
        ],
    ];
});
