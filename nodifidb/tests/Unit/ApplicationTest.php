<?php

namespace Tests\Unit;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use BadMethodCallException;
use Illuminate\Support\Str;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

class ApplicationTest extends TenantedTestCase
{
    /** @test */
    public function it_generates_a_guid_when_creating_a_new_application_record()
    {
        Str::createUuidsUsing(fn () => 'aaaa-bbbbbb-cccccc-dddd');

        $application = Application::create();

        $this->assertSame('aaaa-bbbbbb-cccccc-dddd', $application->guid);

        Str::createUuidsNormally();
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

        EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
    }

    /** @test */
    public function it_sets_the_status_into_draft_when_creating_a_new_application_record_with_null()
    {
        $application = Application::create([
            'status' => null,
        ]);

        EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
    }

    /** @test */
    public function it_disallows_setting_a_status_when_creating_a_new_application_record()
    {
        $application = Application::create([
            'status' => 'Committed',
        ]);

        EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
    }

    /** @test */
    public function it_sets_status_from_string()
    {
        $application = tap(Application::create(), function (Application $application) {
            $application->update([
                'status' => 'Closed - Won',
            ]);
        });

        EnumAssertions::assertSameEnum(ApplicationStatus::closedWon(), $application->status);
    }

    /** @test */
    public function it_handles_null_status()
    {
        $application = tap(Application::create(), function (Application $application) {
            $application->update([
                'status' => null,
            ]);
        });

        $this->assertNull($application->status);
    }

    /** @test */
    public function it_handles_invalid_application_status()
    {
        $this->expectException(BadMethodCallException::class);

        tap(Application::create(), function (Application $application) {
            $application->update([
                'status' => 'This is totally invalid',
            ]);
        });
    }

    /** @test */
    public function it_sets_the_stage_into_active_when_creating_a_new_application_record()
    {
        $application = Application::create();

        EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
    }

    /** @test */
    public function it_sets_the_stage_into_active_when_creating_a_new_application_record_with_null()
    {
        $application = Application::create([
            'stage' => null,
        ]);

        EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
    }

    /** @test */
    public function it_disallows_setting_a_stage_when_creating_a_new_application_record()
    {
        $application = Application::create([
            'stage' => 'Submitting to Target',
        ]);

        EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
    }

    /** @test */
    public function it_sets_stage_from_string()
    {
        $application = tap(Application::create(), function (Application $application) {
            $application->update([
                'stage' => 'Application Review',
            ]);
        });

        EnumAssertions::assertSameEnum(ApplicationStage::applicationReview(), $application->stage);
    }

    /** @test */
    public function it_sets_stage_from_enum()
    {
        $application = tap(Application::create(), function (Application $application) {
            $application->update([
                'stage' => ApplicationStage::appDocsReceivedNotChecked(),
            ]);
        });

        EnumAssertions::assertSameEnum(ApplicationStage::appDocsReceivedNotChecked(), $application->stage);
    }

    /** @test */
    public function it_handles_null_stage()
    {
        $application = tap(Application::create(), function (Application $application) {
            $application->update([
                'stage' => null,
            ]);
        });

        $this->assertNull($application->stage);
    }

    /** @test */
    public function it_handles_invalid_application_stage()
    {
        $this->expectException(BadMethodCallException::class);

        tap(Application::create(), function (Application $application) {
            $application->update([
                'stage' => 'This is totally invalid',
            ]);
        });
    }

    /** @test */
    public function it_sets_target_null()
    {
        $application = Application::create([
            'target' => null,
        ]);

        $this->assertNull($application->target);
    }

    /** @test */
    public function it_sets_target_from_string()
    {
        $application = tap(Application::create(), function (Application $application) {
            $application->update([
                'target' => 'Lender',
            ]);
        });

        EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
    }

    /** @test */
    public function it_sets_target_from_enum()
    {
        $application = tap(Application::create(), function (Application $application) {
            $application->update([
                'target' => ApplicationTarget::assister(),
            ]);
        });

        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
    }

    /** @test */
    public function it_handles_null_target()
    {
        $application = tap(Application::create(), function (Application $application) {
            $application->update([
                'target' => null,
            ]);
        });

        $this->assertNull($application->target);
    }

    /** @test */
    public function it_handles_invalid_application_target()
    {
        $this->expectException(BadMethodCallException::class);

        tap(Application::create(), function (Application $application) {
            $application->update([
                'target' => 'This is totally invalid',
            ]);
        });
    }
}
