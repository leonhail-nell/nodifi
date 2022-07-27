<?php

namespace Tests\Unit;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

class ApplicationTest extends TenantedTestCase
{
    /** @test */
    public function it_generates_a_guid_when_creating_a_new_application_record()
    {
        $application = Application::create();

        $this->assertNotNull($application->guid);
        $this->assertTrue(Uuid::isValid($application->guid));
    }

    /** @test */
    public function it_uses_an_existing_guid_if_it_has_been_specified()
    {
        $application = Application::create([
            'guid' => $guid = (string) Str::uuid(),
        ]);

        $this->assertSame($guid, $application->guid);
    }

    /** @test */
    public function it_sets_the_status_into_draft_when_creating_a_new_application_record()
    {
        $application = Application::create();

        $this->assertNotNull($application->status);
        EnumAssertions::assertSameEnumValue(ApplicationStatus::draft(), $application->status);
    }

    /** @test */
    public function it_sets_the_status_into_draft_when_creating_a_new_application_record_with_null()
    {
        $application = Application::create([
            'status' => null,
        ]);

        $this->assertNotNull($application->status);
        EnumAssertions::assertSameEnumValue(ApplicationStatus::draft(), $application->status);
    }

    /** @test */
    public function it_disallows_setting_a_status_when_creating_a_new_application_record()
    {
        $application = Application::create([
            'status' => 'Committed',
        ]);

        EnumAssertions::assertSameEnumValue(ApplicationStatus::draft(), $application->status);
    }

    /** @test */
    public function it_sets_the_stage_into_active_when_creating_a_new_application_record()
    {
        $application = Application::create();

        $this->assertNotNull($application->stage);
        EnumAssertions::assertSameEnumValue(ApplicationStage::active(), $application->stage);
    }

    /** @test */
    public function it_sets_the_stage_into_active_when_creating_a_new_application_record_with_null()
    {
        $application = Application::create([
            'stage' => null,
        ]);

        $this->assertNotNull($application->stage);
        EnumAssertions::assertSameEnumValue(ApplicationStage::active(), $application->stage);
    }

    /** @test */
    public function it_disallows_setting_a_stage_when_creating_a_new_application_record()
    {
        $application = Application::create([
            'stage' => 'Submitting to Target',
        ]);

        EnumAssertions::assertSameEnumValue(ApplicationStage::active(), $application->stage);
    }
}
