<?php

declare(strict_types=1);

namespace Tests\Browser\Pages;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Page;

class GroupSettingsPage extends Page
{
    public function __construct(private int $group)
    {
    }

    public function url(): string
    {
        return route('inertia.settings.group', [
            'group' => $this->group,
        ]);
    }

    public function assert(Browser $browser): void
    {
        $browser->assertUrlIs($this->url());
    }

    public function elements(): array
    {
        return [
            '@selected-group' => '#groupSettingsSelectedGroup',
            '@select-group-input' => '#groupSettingsSelectGroupInput',
        ];
    }

    public function assertSelectedGroupIs(Browser $browser, string $group): void
    {
        $browser
            ->assertSeeIn('@selected-group', $group);
    }

    public function selectGroup(Browser $browser, string $group)
    {
        $browser
            ->click('@select-group-input .group-select-input')
            ->waitForTransition()
            ->type('.p-dropdown-panel .group-select-filter-input', $group)
            ->waitForTransition()
            ->waitUntilGroupsNotLoading();

        $browser
            ->element('.p-dropdown-panel .p-dropdown-items li:first-child')
            ->click();

        $browser
            ->waitForInertia()
            ->waitForTransition()
            ->waitUntilGroupsNotLoading();
    }

    public function waitUntilGroupsNotLoading(Browser $browser)
    {
        $browser->waitUntilMissing('@select-group-input .group-select-input.p-disabled', 2);
    }
}
