<?php

declare(strict_types=1);

use App\Actions\Tenant\UpdateBrandConfig;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('updates brand config', function () {
    UpdateBrandConfig::make()->handle(
        tenant(),
        'onlineloans',
        '#000000',
        '#bbbbbb',
        '#ffffff'
    );

    with(tenant(), function ($tenant) {
        expect(data_get($tenant, 'theme.logo'))->toEqual('onlineloans');
        expect(data_get($tenant, 'theme.primary_colour'))->toEqual('#000000');
        expect(data_get($tenant, 'theme.secondary_colour'))->toEqual('#bbbbbb');
        expect(data_get($tenant, 'theme.tertiary_colour'))->toEqual('#ffffff');
    });
});

it('throws when invalid', function ($logo, $primary, $secondary, $tertiary) {
    $this->expectException(InvalidArgumentException::class);

    UpdateBrandConfig::make()->handle(
        tenant(),
        $logo,
        $primary,
        $secondary,
        $tertiary
    );
})->with('itThrowsWhenInvalidProvider');

dataset('itThrowsWhenInvalidProvider', function () {
    yield [
        'nodifi',
        '#0000000',
        '#000000',
        '#000000',
    ];

    yield [
        'lmg',
        '#000000',
        'yeet',
        '#000000',
    ];
});
