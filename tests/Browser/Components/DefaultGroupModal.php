<?php

declare(strict_types=1);

namespace Tests\Browser\Components;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Component as BaseComponent;

class DefaultGroupModal extends BaseComponent
{
    public function selector(): string
    {
        return '#defaultGroupModal';
    }

    public function assert(Browser $browser): void
    {
        $browser->assertVisible($this->selector());
    }

    public function elements(): array
    {
        return [
            '@groups' => '#defaultGroupModalGroups',
            '@confirm' => '#defaultGroupModalConfirm',
        ];
    }

    public function selectGroup(Browser $browser, string $group)
    {
        $browser
            ->click('@groups')
            ->waitForTransition()
            ->type('#defaultGroupModalGroupsFilter', $group)
            ->waitForTransition()
            ->waitUntilGroupsNotLoading();

        $browser
            ->element('#defaultGroupModalGroups_0')
            ->click();

        $browser
            ->waitForTransition()
            ->waitUntilGroupsNotLoading();
    }

    public function waitUntilGroupsNotLoading(Browser $browser)
    {
        $browser->waitUntilMissing('@groups.p-disabled', 2);
    }

    public function confirm(Browser $browser)
    {
        $browser
            ->click('@confirm')
            ->waitForTransition();
    }
}
