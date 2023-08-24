<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\ApplicationData;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\AppLoanType;
use Tests\TenantedTestCase;

/**
 * @group Data
 */
class ApplicationDataTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_creates_the_data_object(): void
    {
        $this->assertInstanceOf(
            ApplicationData::class,
            ApplicationData::from(
                Application::factory()
                    ->consumerIndividual()
                    ->settled()
                    ->create()
            )
        );
    }

    /**
     * @test
     */
    public function it_creates_from_empty_model(): void
    {
        $this->assertInstanceOf(
            ApplicationData::class,
            ApplicationData::from(
                Application::factory()->create()
            )
        );
    }

    /**
     * @test
     */
    public function it_uses_correct_lender_data_in_the_object(): void
    {
        $application = Application::factory()
            ->consumerIndividual()
            ->submitted()
            ->withOwner()
            ->withLenderSubmissions()
            ->withActiveLenderSubmissionsNowFinance()
            ->withLoanSelectedLenderNowFinance()
            ->create();

        $data = ApplicationData::from($application);

        $this->assertEquals('Co-Pilot', $data->referralType);
        $this->assertEquals(AppLoanType::consumerAsset(), $data->type);
        $this->assertEquals('now-finance', $data->activeLender);
    }
}
