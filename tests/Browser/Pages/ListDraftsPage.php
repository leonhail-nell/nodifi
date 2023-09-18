<?php

declare(strict_types=1);

namespace Tests\Browser\Pages;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Page;

class ListDraftsPage extends Page
{
    public function url(): string
    {
        return route('inertia.applications.drafts');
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
            ->click(sprintf('#listDraftActions_%s > button', $guid))
            ->waitForTransition()
            ->clickLink($actionName);
    }
}
