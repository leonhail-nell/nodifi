<?php

declare(strict_types=1);

namespace Tests\Feature\Console;

use App\Tenant;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Console\Exception\RuntimeException;
use Tests\TestCase;

#[Group('Slow')]
#[Group('Branding')]
/**
 * Don't convert this to Pest; there is some issue resetting Artisan expectations between
 * the two test functions that use data providers that cause mock expectations to fail.
 */
class UpdateBrandForTenantTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'tenancy.create_database' => false,
            // 'tenancy.delete_database_after_tenant_deletion' => true,
        ]);

        $this->tenant = tenancy()->model()->create([
            'name' => 'Tenant Brand',
        ]);

        // $this->beforeApplicationDestroyed(fn () => $this->tenant->delete());
    }

    protected function tearDown(): void
    {
        config([
            // 'tenancy.create_database' => false,
            // 'tenancy.delete_database_after_tenant_deletion' => false,
        ]);

        parent::tearDown();
    }

    public static function itErrorsWhenInvalidProvider(): iterable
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

    public static function itErrorsWithInvalidArgsProvider(): iterable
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

    #[Test]
    public function it_updates_a_tenant(): void
    {
        $theme = $this->tenant->getInternal('theme');
        $this->tenant->setInternal('theme', []);

        $this
            ->artisan('tenants:update-brand onlineloans #000000 #bbbbbb #ffffff')
            ->expectsQuestion('For which tenant do you need to update the brand?', $this->tenant->id)
            ->assertExitCode(0);

        tap($this->tenant->fresh(), function (Tenant $tenant) {
            $this->assertEquals('onlineloans', data_get($tenant, 'theme.logo'));
            $this->assertEquals('#000000', data_get($tenant, 'theme.primary_colour'));
            $this->assertEquals('#bbbbbb', data_get($tenant, 'theme.secondary_colour'));
            $this->assertEquals('#ffffff', data_get($tenant, 'theme.tertiary_colour'));
        });

        $this->tenant->setInternal('theme', $theme);
    }

    #[DataProvider('itErrorsWhenInvalidProvider')]
    #[Test]
    public function it_errors_when_invalid(string $logo, string $primary, string $secondary, string $tertiary): void
    {
        $theme = $this->tenant->getInternal('theme');
        $this->tenant->setInternal('theme', []);

        $this
            ->artisan(sprintf('tenants:update-brand %s %s %s %s', $logo, $primary, $secondary, $tertiary))
            ->expectsQuestion('For which tenant do you need to update the brand?', $this->tenant->id)
            ->assertExitCode(1);

        with($this->tenant->fresh(), function ($tenant) {
            $this->assertEquals(null, data_get($tenant, 'theme'));
        });

        $this->tenant->setInternal('theme', $theme);
    }

    #[DataProvider('itErrorsWithInvalidArgsProvider')]
    #[Test]
    public function it_errors_with_invalid_args(string $logo, string $primary, string $secondary, string $tertiary): void
    {
        $theme = $this->tenant->getInternal('theme');
        $this->tenant->setInternal('theme', []);

        $this->expectException(RuntimeException::class);

        $this
            ->artisan(sprintf('tenants:update-brand %s %s %s %s', $logo, $primary, $secondary, $tertiary))
            ->expectsQuestion('For which tenant do you need to update the brand?', $this->tenant->id);

        with($this->tenant->fresh(), function ($tenant) {
            $this->assertEquals(null, data_get($tenant, 'theme'));
        });

        $this->tenant->setInternal('theme', $theme);
    }
}
