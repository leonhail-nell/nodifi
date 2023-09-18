<?php

declare(strict_types=1);

namespace Tests\Browser\Pages;

use App\Models\Application\Application;
use Laravel\Dusk\Browser;
use Laravel\Dusk\Page;

class ApplicationFilesPage extends Page
{
    public function __construct(private Application $application)
    {
    }

    public function url(): string
    {
        return route('inertia.applications.files', [
            'application' => $this->application->guid,
        ]);
    }

    public function assert(Browser $browser): void
    {
        $browser->assertUrlIs($this->url());
    }

    public function elements(): array
    {
        return [];
    }
}
