<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications;

use App\Actions\Applications\Withdraw;
use App\Events\FileNote\Created;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class WithdrawTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Event::fake();
    }

    /**
     * @test
     */
    public function it_creates_a_file_note(): void
    {
        $application = Application::factory()
            ->submitted()
            ->targetAssister()
            ->withOwner()
            ->withActiveAssisterSubmissions()
            ->create();

        $message = 'I don\'t want this application anymore.';

        $user = $this->resolveActor('admin');

        $this->app->get(Withdraw::class)->__invoke($application, $user, $message);

        Event::assertDispatched(Created::class, fn ($event) => $event->application->is($application)
            && Str::contains($event->fileNote->sf_comment_body, $message)
            && $event->fileNote->sf_creator_name === $user->username
        );

        $this->assertCount(1, $application->fileNotes);
    }

    /**
     * @test
     */
    public function it_fails_if_theres_no_active_assister_submission(): void
    {
        $this->expectException(ApplicationException::class);
        $this->expectExceptionCode(6);

        $application = Application::factory()
            ->submitted()
            ->targetAssister()
            ->withOwner()
            ->create();

        $this->app->get(Withdraw::class)->__invoke(
            $application,
            $this->resolveActor('admin'),
            'test message'
        );
    }
}
