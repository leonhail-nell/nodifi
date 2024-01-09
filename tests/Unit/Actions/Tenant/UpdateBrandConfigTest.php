<?php

declare(strict_types=1);

namespace Tests\Unit\Actions\Tenant;

use App\Actions\Tenant\UpdateBrandConfig;
use InvalidArgumentException;
use Tests\TenantedTestCase;

/**
 * @group Tenant
 */
class UpdateBrandConfigTest extends TenantedTestCase
{
    /** @test */
    public function it_updates_brand_config()
    {
        UpdateBrandConfig::make()->handle(
            tenant(),
            'onlineloans',
            '#000000',
            '#bbbbbb',
            '#ffffff'
        );

        with(tenant(), function ($tenant) {
            $this->assertEquals('onlineloans', data_get($tenant, 'theme.logo'));
            $this->assertEquals('#000000', data_get($tenant, 'theme.primary_colour'));
            $this->assertEquals('#bbbbbb', data_get($tenant, 'theme.secondary_colour'));
            $this->assertEquals('#ffffff', data_get($tenant, 'theme.tertiary_colour'));
        });
    }

    /**
     * @test
     *
     * @dataProvider itThrowsWhenInvalidProvider
     */
    public function it_throws_when_invalid($logo, $primary, $secondary, $tertiary)
    {
        $this->expectException(InvalidArgumentException::class);

        UpdateBrandConfig::make()->handle(
            tenant(),
            $logo,
            $primary,
            $secondary,
            $tertiary
        );
    }

    public static function itThrowsWhenInvalidProvider(): iterable
    {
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

        yield [
            'medezi',
            '#0000000',
            '#000000',
            '&^$%',
        ];
    }
}
