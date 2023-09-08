<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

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
use App\Models\Application as Models;
use App\Nodifi\ModelStore;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class FinancedGoodsTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_financed_goods()
    {
        $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

        $dto = FinancedGoodsType::fromPurchases($application->purchases);

        $this->assertCount(1, $dto->motorVehicles->motorVehicle);
        $this->assertSame(ModelStore::get($application->purchases->first()), $dto->motorVehicles->motorVehicle[0]->UniqueID);

        $this->assertMatchesXmlSnapshot(
            $this->xmlWithoutKeys($dto->toArray(), ['UniqueID', 'Reference'])
        );
    }

    /**
     * @test
     *
     * @dataProvider financedGoodsTypeProvider
     *
     * @param  class-string<\App\Lenders\Integrations\Westpac\DataTransferObjects\FinancedGoodType>  $financedGoodType
     */
    public function it_maps_supported_financed_good_types(
        callable $factory,
        string $group,
        string $key,
        string $financedGoodType,
    ) {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->has(Models\Loan::factory())
            ->has($factory())
            ->create();

        $dto = FinancedGoodsType::fromPurchases($application->purchases);

        $this->assertInstanceOf($financedGoodType, $dto->{$group}->{$key}[0]);
        $this->assertSame(ModelStore::get($application->purchases->first()), $dto->{$group}->{$key}[0]->UniqueID);
    }

    public function financedGoodsTypeProvider(): array
    {
        return [
            'Motor Vehicle' => [
                fn () => Models\Purchase::factory()->motorVehicle(),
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
    }
}
