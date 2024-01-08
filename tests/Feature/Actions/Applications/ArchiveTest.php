<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications;

use App\Actions\Applications\Archive;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;
use Throwable;

/**
 * @group Applications
 */
class ArchiveTest extends TenantedTestCase
{
    use MocksSnowflakes;

    protected function setUp(): void
    {
        $this->travelTo('2018-06-24 11:59:59');

        parent::setUp();

        $this->beforeApplicationDestroyed(fn () => $this->travelBack());
    }

    /**
     * @test
     */
    public function it_archives_an_application(): void
    {
        $application = Application::factory()->draft()->create();

        Archive::make()->__invoke($application);

        $this->assertEquals(Date::now(), $application->refresh()->archived_at);
    }

    /**
     * @test
     */
    public function it_doesnt_archive_a_scenario(): void
    {
        $this->expectException(ApplicationException::class);
        $this->expectExceptionCode(1);

        $application = Application::factory()->scenario()->create();

        Archive::make()->__invoke($application);
    }

    /**
     * @test
     */
    public function it_doesnt_set_archived_at_on_a_scenario(): void
    {
        $application = Application::factory()->scenario()->create();

        try {
            Archive::make()->__invoke($application);
        } catch (Throwable $e) {
        }

        $this->assertNull($application->refresh()->archived_at);
    }

    /**
     * @test
     */
    public function it_doesnt_archive_an_already_archived_application(): void
    {
        $this->expectException(ApplicationException::class);
        $this->expectExceptionCode(2);

        $application = Application::factory()->archived()->create();

        Archive::make()->__invoke($application);
    }
}
