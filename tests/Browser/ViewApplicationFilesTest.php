<?php

declare(strict_types=1);

namespace Tests\Browser;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use Laravel\Dusk\Browser;
use Tests\Browser\Pages\ApplicationFilesPage;
use Tests\Browser\Pages\ListDraftsPage;
use Tests\TenantedDuskTestCase;

/**
 * @group Browser
 */
class ViewApplicationFilesTest extends TenantedDuskTestCase
{
    public function setUp(): void
    {
        parent::setUp();

        if (! file_exists(config('boxapi.private_key_file'))) {
            $this->markTestSkipped();
        }
    }

    /**
     * @test
     */
    public function it_creates_and_displays_correct_box_folders()
    {
        $application = Application::factory()
            ->draft()
            ->withOwner()
            ->withLoan()
            ->create();

        $this->browse(function (Browser $browser) use ($application) {
            $browser
                ->loginAs($this->resolveActor('admin'))
                ->visit(new ListDraftsPage())
                ->clickActionOnApplication($application->guid, 'Files')
                ->waitForInertia()
                ->on(new ApplicationFilesPage($application))
                ->assertSee('Your application file folders are still being set up. Please refresh the page in a few minutes.');

            CreateFoldersForApplication::dispatchSync($application);

            $browser
                ->refresh()
                ->waitForTextIn('.be-breadcrumbs', sprintf('PARTNER FOLDER - %s', $application->guid))
                ->assertSee('CLIENT FILES')
                ->assertDontSee('All Files');
        });
    }
}
