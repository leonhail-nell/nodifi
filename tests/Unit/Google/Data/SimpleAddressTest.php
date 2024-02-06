<?php

declare(strict_types=1);

namespace Tests\Unit\Google\Data;

use App\Google\Data\SimpleAddress;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Data');

it('creates the data object', function (): void {
    $this->assertInstanceOf(
        SimpleAddress::class,
        new SimpleAddress('placeId', 'description')
    );
});

it('creates the data object from places response in snake case', function (): void {
    $json = [
        'place_id' => 'placeId',
        'description' => 'description',
    ];
    $this->assertInstanceOf(
        SimpleAddress::class,
        SimpleAddress::from($json)
    );
});
