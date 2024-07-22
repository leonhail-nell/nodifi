<?php

declare(strict_types=1);

use App\Enums\MyCRM\Engagement\EntityPartyType;
use App\Nodifi\Enum\Kinds;
use Tests\TestCase;

uses(TestCase::class);

/**
 * @param  (callable(): \App\Nodifi\Enum\Kinds\Business)  $kind
 */
it('correctly maps nodifi business to MyCRM entity party type', function (
    callable $kind,
    ?EntityPartyType $partyType = null,
) {
    expect($kind()?->toMyCRM())->toBe($partyType);
})->with([
    'Company' => [
        fn () => Kinds\Business::company(),
        EntityPartyType::Company,
    ],
    'Trust' => [
        fn () => Kinds\Business::trust(),
        EntityPartyType::Trust,
    ],
    'Partnership' => [
        fn () => Kinds\Business::partnership(),
        EntityPartyType::Unknown,
    ],
]);
