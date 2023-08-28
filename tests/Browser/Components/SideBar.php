<?php

declare(strict_types=1);

namespace Tests\Browser\Components;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Component as BaseComponent;

class SideBar extends BaseComponent
{
    public function selector(): string
    {
        return '#sideBar';
    }

    public function assert(Browser $browser): void
    {
        $browser
            ->assertVisible($this->selector());
    }

    public function elements(): array
    {
        return [];
    }
}
