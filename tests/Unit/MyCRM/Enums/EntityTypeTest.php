<?php

declare(strict_types=1);

use App\MyCRM\Enums\EntityType;

describe(EntityType::class, function () {
    it('maps nodifi crm values to mycrm entity type', function (?string $entityType, EntityType $expected) {
        expect(EntityType::fromNodifiCrm($entityType))->toBe($expected);
    })->with([
        'Empty string' => ['', EntityType::Company],
        'Null' => [null, EntityType::Company],
        'Company' => ['Company', EntityType::Company],
        'Partnership' => ['Partnership', EntityType::Partnership],
        'Sole Trader' => ['Sole Trader', EntityType::SoleTrader],
        'Trust' => ['Trust', EntityType::Trust],
    ]);
});
