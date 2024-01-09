<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\LiabilitiesType;
use Database\Seeders\Scenarios\IndividualTrusteeWithYellowGoods;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps liabilities', function () {
    $application = $this->seedScenario(IndividualTrusteeWithYellowGoods::class, LenderSlug::Westpac);

    $dto = LiabilitiesType::fromApplication($application);

    $this->assertValidUlid($dto->UniqueID);
    $this->assertValidUlid($dto->liability[0]->UniqueID);
    $this->assertValidUlid($dto->liability[1]->UniqueID);
    $this->assertValidUlid($dto->liability[2]->UniqueID);

    expect($dto->liability)->toHaveCount(3);
});
