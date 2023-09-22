<?php

declare(strict_types=1);

namespace Tests\Browser\Pages;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Page;

class ListSubmissionsPage extends Page
{
    public function url(): string
    {
        return route('inertia.applications.submissions');
    }

    public function assert(Browser $browser): void
    {
        $browser->assertUrlIs($this->url());
    }

    public function elements(): array
    {
        return [];
    }

    public function clickActionOnApplication(Browser $browser, string $guid, string $actionName)
    {
        $browser
            ->click(sprintf('#applicationActions_%s > button', $guid))
            ->waitForTransition()
            ->clickLink($actionName);
    }
}
