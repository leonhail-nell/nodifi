<?php

declare(strict_types=1);

use App\MyCRM\Enums\PartyType;
use App\Nodifi\Enum\Kinds\Business;
use Tests\TestCase;

uses(TestCase::class);

/**
 * @param  (callable(): Business)  $kind
 */
it('correctly maps nodifi business to MyCRM entity party type', function (
    Business $kind,
    PartyType $partyType,
) {
    expect($kind->toMyCRM())->toBe($partyType);
})->with([
    'Company' => [
        fn () => Business::company(),
        PartyType::Company,
    ],
    'Trust' => [
        fn () => Business::trust(),
        PartyType::Trust,
    ],
    'Partnership' => [
        fn () => Business::partnership(),
        PartyType::Partnership,
    ],
]);
