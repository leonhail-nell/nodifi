<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications;

use App\Actions\Applications\Archive;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;
use Throwable;

/**
 * @group Applications
 */
class ArchiveTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_archives_an_application(): void
    {
        Date::setTestNow('1994-06-24 11:59:59');
        $application = Application::factory()->draft()->create();

        Archive::make()->__invoke($application);

        $this->assertEquals($application->refresh()->archived_at, Date::now());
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

        $this->assertNull($application->refresh()->archived_at);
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
