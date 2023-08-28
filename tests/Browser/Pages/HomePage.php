<?php

declare(strict_types=1);

namespace Tests\Browser\Pages;

use Laravel\Dusk\Browser;

class HomePage extends Page
{
    public function url(): string
    {
        return route('inertia.home');
    }

    public function assert(Browser $browser): void
    {
        $browser
            ->assertUrlIs($this->url())
            ->assertTitle('Home - Nodifi')
            ->assertSee('Welcome');
    }

    public function elements(): array
    {
        return [];
    }
}
