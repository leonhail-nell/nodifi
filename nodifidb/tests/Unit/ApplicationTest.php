<?php

namespace Tests\Unit;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use BadMethodCallException;
use Illuminate\Support\Str;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\FactoryHelpers;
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

    /**
     * @test
     * @dataProvider lenderProvider
     */
    public function it_gets_active_corresponding_lender_submission(string $lenderSlug, string $state, array $lenderData, array $assertion)
    {
        if (! empty($lenderData)) {
            $lender = FactoryHelpers::factory('lenders')->create($lenderData);
            FactoryHelpers::factory('lender-quote-algorithms')->create([
                'slug' => $lenderSlug,
            ])->lender()->associate($lender)->save();
        }

        $application = FactoryHelpers::factory('applications')->state($state)->create();

        $this->assertEquals($assertion['active-count'], $application->getActiveLenderSubmissionFromLenderSlug($lenderSlug)->count());
        $this->assertSame($assertion['lender-name'], $application->getActiveLenderSubmissionFromLenderSlug($lenderSlug)->first()->lender->name);
    }

    public function lenderProvider(): iterable
    {
        yield 'Not Now Finance' => ['api-personal-not-now-finance', 'with-active-lenderSubmissions-not-now-finance',
                                        [
                                            'name' => 'Not Now Finance',
                                            'slug' => 'not-now-finance',
                                            'logo' => 'lender-logo-not-nowfinance',
                                        ],
                                        [
                                            'active-count' => 1,
                                            'lender-name' => 'Not Now Finance',
                                        ],
                                    ];

        yield 'Snow Capital'    => ['api-personal-snow-capital', 'with-active-lenderSubmissions-snow-capital',
                                        [
                                            'name' => 'Snow Capital',
                                            'slug' => 'snow-capital',
                                            'logo' => 'lender-logo-snow-capital',
                                        ],
                                        [
                                            'active-count' => 1,
                                            'lender-name' => 'Snow Capital',
                                        ],
                                    ];

        yield 'Now Finance'     => ['api-personal-now-finance', 'with-active-lenderSubmissions-now-finance',
                                        [],
                                        [
                                            'active-count' => 1,
                                            'lender-name' => 'Now Finance',
                                        ],
                                    ];
    }
}
