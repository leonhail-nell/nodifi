<?php

declare(strict_types=1);

namespace Tests\Browser\Components;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Component as BaseComponent;

class TopBar extends BaseComponent
{
    public function selector(): string
    {
        return '#topBar';
    }

    public function assert(Browser $browser): void
    {
        $browser->assertVisible($this->selector());
    }

    public function elements(): array
    {
        return [
            '@user-menu' => '#userMenu > button',
        ];
    }

    public function clickLogoutButton(Browser $browser): void
    {
        $browser
            ->click('@user-menu')
            ->clickLink('Logout', 'button')
            ->waitForInertia();
    }
}
