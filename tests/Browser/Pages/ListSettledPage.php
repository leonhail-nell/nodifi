<?php

declare(strict_types=1);

namespace Tests\Browser\Pages;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Page;

class ListSettledPage extends Page
{
    public function url(): string
    {
        return route('inertia.applications.settled');
    }

    public function assert(Browser $browser): void
    {
        $browser->assertUrlIs($this->url());
    }

    public function elements(): array
    {
        return [
            '@element' => '#selector',
        ];
    }
}
