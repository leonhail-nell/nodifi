<?php

declare(strict_types=1);

use App\MyCRM\Enums\PartyType;
use App\Nodifi\Enum\Kinds;
use Tests\TestCase;

uses(TestCase::class);

/**
 * @param  (callable(): \App\Nodifi\Enum\Kinds\Business)  $kind
 */
it('correctly maps nodifi business to MyCRM entity party type', function (
    Kinds\Business $kind,
    PartyType $partyType,
) {
    expect($kind->toMyCRM())->toBe($partyType);
})->with([
    'Company' => [
        fn () => Kinds\Business::company(),
        PartyType::Company,
    ],
    'Trust' => [
        fn () => Kinds\Business::trust(),
        PartyType::Trust,
    ],
    'Partnership' => [
        fn () => Kinds\Business::partnership(),
        PartyType::Partnership,
    ],
]);
