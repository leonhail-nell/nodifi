<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications;

use App\Actions\Applications\ConvertToFile;
use App\Enums\LenderSlug;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class ConvertToFileTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_returns_a_valid_file_path(): void
    {
        Storage::fake();

        $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

        $path = ConvertToFile::make()->__invoke($application);

        Storage::assertExists($path);
    }

    /**
     * @test
     */
    public function it_returns_the_file_url()
    {
        Storage::fake();

        $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

        $path = ConvertToFile::make()->__invoke($application);

        $uri = ConvertToFile::make()->__invoke(
            application: $application,
            returnUrl: true,
        );

        $this->assertEquals(asset($path), $uri);
    }
}
