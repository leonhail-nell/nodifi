<?php

declare(strict_types=1);

namespace Tests\Browser\Components;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Component as BaseComponent;

class OwnerAssignmentModal extends BaseComponent
{
    public function selector(): string
    {
        return '#ownerAssignmentModal';
    }

    public function assert(Browser $browser): void
    {
        $browser->assertVisible($this->selector());
    }

    public function elements(): array
    {
        return [
            '@owner-submission-me' => '#ownerAssignmentModalOwnerSubmission div[aria-label="Me"]',
            '@owner-submission-another-user' => '#ownerAssignmentModalOwnerSubmission div[aria-label="Another User"]',
            '@users' => '#ownerAssignmentModalUsers',
            '@groups' => '#ownerAssignmentModalGroups',
            '@confirm' => '#ownerAssignmentModalConfirm',
        ];
    }

    public function selectAnotherUser(Browser $browser)
    {
        $browser
            ->click('@owner-submission-another-user')
            ->waitUntilUsersNotLoading();
    }

    public function selectMe(Browser $browser)
    {
        $browser
            ->click('@owner-submission-me')
            ->waitUntilGroupsNotLoading();
    }

    public function selectUser(Browser $browser, string $user)
    {
        $browser
            ->click('@users')
            ->waitForTransition()
            ->type('#ownerAssignmentModalUsersFilter', $user)
            ->waitForTransition()
            ->waitUntilUsersNotLoading();

        $browser
            ->element('#ownerAssignmentModalUsers_0')
            ->click();

        $browser
            ->waitForTransition()
            ->waitUntilUsersNotLoading();
    }

    public function selectGroup(Browser $browser, string $group)
    {
        $browser
            ->click('@groups')
            ->waitForTransition()
            ->type('#ownerAssignmentModalGroupsFilter', $group)
            ->waitForTransition()
            ->waitUntilGroupsNotLoading();

        $browser
            ->element('#ownerAssignmentModalGroups_0')
            ->click();

        $browser
            ->waitForTransition()
            ->waitUntilGroupsNotLoading();
    }

    public function waitUntilUsersNotLoading(Browser $browser)
    {
        $browser->waitUntilMissing('@users.p-disabled', 2);
    }

    public function waitUntilGroupsNotLoading(Browser $browser)
    {
        $browser->waitUntilMissing('@groups.p-disabled', 2);
    }

    public function assertUserIsSelected(Browser $browser, string $user)
    {
        $browser->assertSeeIn('@users', $user);
    }

    public function assertGroupIsSelected(Browser $browser, string $group)
    {
        $browser->assertSeeIn('@groups', $group);
    }

    public function confirm(Browser $browser)
    {
        $browser
            ->click('@confirm')
            ->waitForTransition();
    }
}
