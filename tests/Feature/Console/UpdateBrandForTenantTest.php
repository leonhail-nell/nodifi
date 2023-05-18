<?php

declare(strict_types=1);

namespace Tests\Feature\Console;

use App\Tenant;
use Symfony\Component\Console\Exception\RuntimeException;
use Tests\TenantedTestCase;

/**
 * @group Branding
 */
class UpdateBrandForTenantTest extends TenantedTestCase
{
    /** @test */
    public function it_updates_a_tenant()
    {
        $this
            ->artisan('tenants:update-brand onlineloans #000000 #bbbbbb #ffffff')
            ->expectsQuestion('For which tenant do you need to update the brand?', tenant()->id)
            ->assertExitCode(0);

        with(Tenant::query()->first(), function ($tenant) {
            $this->assertEquals('onlineloans', data_get($tenant, 'theme.logo'));
            $this->assertEquals('#000000', data_get($tenant, 'theme.primary_colour'));
            $this->assertEquals('#bbbbbb', data_get($tenant, 'theme.secondary_colour'));
            $this->assertEquals('#ffffff', data_get($tenant, 'theme.tertiary_colour'));
        });
    }

    /**
     * @test
     *
     * @dataProvider itErrorsWhenInvalidProvider
     */
    public function it_errors_when_invalid(string $logo, string $primary, string $secondary, string $tertiary)
    {
        $this
            ->artisan(sprintf('tenants:update-brand %s %s %s %s', $logo, $primary, $secondary, $tertiary))
            ->expectsQuestion('For which tenant do you need to update the brand?', tenant()->id)
            ->assertExitCode(1);

        with(tenant(), function ($tenant) {
            $this->assertEquals(null, data_get($tenant, 'theme'));
        });
    }

    /**
     * @test
     *
     * @dataProvider itErrorsWithInvalidArgsProvider
     */
    public function it_errors_with_invalid_args(string $logo, string $primary, string $secondary, string $tertiary)
    {
        $this->expectException(RuntimeException::class);

        $this
            ->artisan(sprintf('tenants:update-brand %s %s %s %s', $logo, $primary, $secondary, $tertiary))
            ->expectsQuestion('For which tenant do you need to update the brand?', tenant()->id);

        with(tenant(), function ($tenant) {
            $this->assertEquals(null, data_get($tenant, 'theme'));
        });
    }

    public function itErrorsWhenInvalidProvider(): iterable
    {
        yield [
            'foo',
            '#000000k',
            '#000000',
            '#000000',
        ];

        yield [
            'foo',
            '#000000',
            '#000000k',
            '#000000',
        ];

        yield [
            'foo',
            '#000000',
            '#000000',
            '#000000k',
        ];
    }

    public function itErrorsWithInvalidArgsProvider(): iterable
    {
        yield [
            'foo bar',
            '#000000',
            '#000000',
            '#000000sdf',
        ];

        yield [
            'foo',
            '#000000',
            '#000000',
            '',
        ];

        yield [
            'foo',
            '#000000',
            '',
            '',
        ];

        yield [
            'foo',
            '',
            '',
            '',
        ];

        yield [
            '',
            '',
            '',
            '',
        ];
    }
}
