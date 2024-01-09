<?php

declare(strict_types=1);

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

uses(
    TenantedTestCase::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps ownership', function () {
    $ownership = collect([
        $person1 = Person::factory()->create(),
        $person2 = Person::factory()->create(),
        $business1 = Business::factory()->create(),
        $business2 = Business::factory()->create(),
    ]);

    $dto = OwnershipType::fromOwnership($ownership);

    expect($dto->percentOwned)->toHaveCount(4);

    $this->assertValidUlid($dto->percentOwned[0]->UniqueID);
    $this->assertValidUlid($dto->percentOwned[1]->UniqueID);
    $this->assertValidUlid($dto->percentOwned[2]->UniqueID);
    $this->assertValidUlid($dto->percentOwned[3]->UniqueID);

    expect($dto->percentOwned[0]->reference)->toBe(ModelStore::get($person1));
    expect($dto->percentOwned[1]->reference)->toBe(ModelStore::get($person2));
    expect($dto->percentOwned[2]->reference)->toBe(ModelStore::get($business1));
    expect($dto->percentOwned[3]->reference)->toBe(ModelStore::get($business2));

    expect($dto->percentOwned[0]->percent)->toBe(25.0);
    expect($dto->percentOwned[1]->percent)->toBe(25.0);
    expect($dto->percentOwned[2]->percent)->toBe(25.0);
    expect($dto->percentOwned[3]->percent)->toBe(25.0);
});

it('correctly maps ownership from asset', function () {
    $asset = Asset::factory()
        ->hasAttached(Person::factory())
        ->hasAttached(Business::factory())
        ->create();

    $dto = OwnershipType::fromAsset($asset);

    expect($dto->percentOwned)->toHaveCount(2);

    $this->assertValidUlid($dto->percentOwned[0]->UniqueID);
    $this->assertValidUlid($dto->percentOwned[1]->UniqueID);

    expect($dto->percentOwned[0]->reference)->toBe(ModelStore::get($asset->people->first()));
    expect($dto->percentOwned[0]->percent)->toBe(50.0);

    expect($dto->percentOwned[1]->reference)->toBe(ModelStore::get($asset->businesses->first()));
    expect($dto->percentOwned[1]->percent)->toBe(50.0);
});

it('correctly maps ownership from liability', function () {
    $liability = Liability::factory()
        ->hasAttached(Person::factory())
        ->hasAttached(Business::factory())
        ->create();

    $dto = OwnershipType::fromLiability($liability);

    expect($dto->percentOwned)->toHaveCount(2);

    $this->assertValidUlid($dto->percentOwned[0]->UniqueID);
    $this->assertValidUlid($dto->percentOwned[1]->UniqueID);

    expect($dto->percentOwned[0]->reference)->toBe(ModelStore::get($liability->people->first()));
    expect($dto->percentOwned[0]->percent)->toBe(50.0);

    expect($dto->percentOwned[1]->reference)->toBe(ModelStore::get($liability->businesses->first()));
    expect($dto->percentOwned[1]->percent)->toBe(50.0);
});

it('correctly maps ownership from purchase', function () {
    $purchase = Purchase::factory()
        ->for(Application::factory()
            ->has(Loan::factory())
        )
        ->create();

    $dto = OwnershipType::fromPurchase($purchase);

    expect($dto->percentOwned)->toHaveCount(1);
    expect($dto->percentOwned[0]->reference)->toBe(ModelStore::get($purchase->application->loan));
    expect($dto->percentOwned[0]->percent)->toBe(100.0);
});
