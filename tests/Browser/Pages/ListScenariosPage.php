<?php

declare(strict_types=1);

namespace Tests\Browser\Pages;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Page;

class ListScenariosPage extends Page
{
    public function url(): string
    {
        return route('inertia.scenarios.index');
    }

    public function assert(Browser $browser): void
    {
        $browser->assertUrlIs($this->url());
    }

    public function elements(): array
    {
        return [];
    }

    public function clickConvertScenario(Browser $browser, string $guid)
    {
        $browser
            ->scrollIntoView(sprintf('#listScenarioActions_%s > button', $guid))
            ->click(sprintf('#listScenarioActions_%s > button', $guid))
            ->waitForTransition()
            ->waitForText('Convert to Application')
            ->clickLink('Convert to Application')
            ->waitForInertia();
    }
}
