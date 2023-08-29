<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\DataTransferObjects\OwnershipType;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Nodifi\ModelStore;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class OwnershipTypeTest extends TenantedTestCase
{
    use ValidatesUlids;

    /** @test */
    public function it_correctly_maps_ownership()
    {
        $ownership = collect([
            $person1 = Person::factory()->create(),
            $person2 = Person::factory()->create(),
            $business1 = Business::factory()->create(),
            $business2 = Business::factory()->create(),
        ]);

        $dto = OwnershipType::fromOwnership($ownership);

        $this->assertCount(4, $dto->percentOwned);

        $this->assertValidUlid($dto->percentOwned[0]->UniqueID);
        $this->assertValidUlid($dto->percentOwned[1]->UniqueID);
        $this->assertValidUlid($dto->percentOwned[2]->UniqueID);
        $this->assertValidUlid($dto->percentOwned[3]->UniqueID);

        $this->assertSame(ModelStore::get($person1), $dto->percentOwned[0]->reference);
        $this->assertSame(ModelStore::get($person2), $dto->percentOwned[1]->reference);
        $this->assertSame(ModelStore::get($business1), $dto->percentOwned[2]->reference);
        $this->assertSame(ModelStore::get($business2), $dto->percentOwned[3]->reference);

        $this->assertSame(25.0, $dto->percentOwned[0]->percent);
        $this->assertSame(25.0, $dto->percentOwned[1]->percent);
        $this->assertSame(25.0, $dto->percentOwned[2]->percent);
        $this->assertSame(25.0, $dto->percentOwned[3]->percent);
    }

    /** @test */
    public function it_correctly_maps_ownership_from_asset()
    {
        $asset = Asset::factory()
            ->hasAttached(Person::factory())
            ->hasAttached(Business::factory())
            ->create();

        $dto = OwnershipType::fromAsset($asset);

        $this->assertCount(2, $dto->percentOwned);

        $this->assertValidUlid($dto->percentOwned[0]->UniqueID);
        $this->assertValidUlid($dto->percentOwned[1]->UniqueID);

        $this->assertSame(ModelStore::get($asset->people->first()), $dto->percentOwned[0]->reference);
        $this->assertSame(50.0, $dto->percentOwned[0]->percent);

        $this->assertSame(ModelStore::get($asset->businesses->first()), $dto->percentOwned[1]->reference);
        $this->assertSame(50.0, $dto->percentOwned[1]->percent);
    }

    /** @test */
    public function it_correctly_maps_ownership_from_liability()
    {
        $liability = Liability::factory()
            ->hasAttached(Person::factory())
            ->hasAttached(Business::factory())
            ->create();

        $dto = OwnershipType::fromLiability($liability);

        $this->assertCount(2, $dto->percentOwned);

        $this->assertValidUlid($dto->percentOwned[0]->UniqueID);
        $this->assertValidUlid($dto->percentOwned[1]->UniqueID);

        $this->assertSame(ModelStore::get($liability->people->first()), $dto->percentOwned[0]->reference);
        $this->assertSame(50.0, $dto->percentOwned[0]->percent);

        $this->assertSame(ModelStore::get($liability->businesses->first()), $dto->percentOwned[1]->reference);
        $this->assertSame(50.0, $dto->percentOwned[1]->percent);
    }

    /** @test */
    public function it_correctly_maps_ownership_from_purchase()
    {
        $purchase = Purchase::factory()
            ->for(Application::factory()
                ->has(Loan::factory())
            )
            ->create();

        $dto = OwnershipType::fromPurchase($purchase);

        $this->assertCount(1, $dto->percentOwned);
        $this->assertSame(ModelStore::get($purchase->application->loan), $dto->percentOwned[0]->reference);
        $this->assertSame(100.0, $dto->percentOwned[0]->percent);
    }
}
