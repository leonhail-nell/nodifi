<?php

declare(strict_types=1);

namespace Tests\Browser\Pages;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Page;

class UserSettingsPage extends Page
{
    public function url(): string
    {
        return route('inertia.settings.user');
    }

    public function assert(Browser $browser): void
    {
        $browser->assertUrlIs($this->url());
    }

    public function elements(): array
    {
        return [
            '@default-group' => '#userSettingsDefaultGroup',
            '@default-group-input' => '#userSettingsDefaultGroupInput',
        ];
    }

    public function assertDefaultGroupIs(Browser $browser, string $group): void
    {
        $browser
            ->scrollIntoView('@default-group')
            ->assertSeeIn('@default-group', $group);
    }

    public function selectGroup(Browser $browser, string $group)
    {
        $browser
            ->scrollIntoView('@default-group-input')
            ->click('@default-group-input .group-select-input')
            ->waitForTransition()
            ->type('.p-dropdown-panel .group-select-filter-input', $group)
            ->waitUntilGroupsNotLoading()
            ->waitForTransition();

        $browser
            ->element('.p-dropdown-panel .p-dropdown-items li:first-child')
            ->click();

        $browser
            ->waitForTransition();
    }

    public function waitUntilGroupsNotLoading(Browser $browser)
    {
        $browser->waitUntilMissing('@default-group-input .group-select-input.p-disabled', 2);
    }
}
