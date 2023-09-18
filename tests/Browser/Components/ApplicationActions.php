<?php

declare(strict_types=1);

namespace Tests\Browser\Components;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Component as BaseComponent;

class ApplicationActions extends BaseComponent
{
    public function selector(): string
    {
        return '#applicationActions';
    }

    public function assert(Browser $browser): void
    {
        $browser
            ->assertVisible($this->selector());
    }

    public function elements(): array
    {
        return [
            '@submitToHub' => '#SubmitToHub',
            '@submitToLender' => '#SubmitToLender',
        ];
    }

    public function assertSubmitToHubVisible(Browser $browser): void
    {
        $browser
            ->assertVisible('@submitToHub');
    }

    public function assertSubmitToHubNotVisible(Browser $browser): void
    {
        $browser
            ->assertMissing('@submitToHub');
    }

    public function assertSubmitToLenderVisible(Browser $browser): void
    {
        $browser
            ->assertVisible('@submitToLender');
    }

    public function assertSubmitToLenderNotVisible(Browser $browser): void
    {
        $browser
            ->assertMissing('@submitToLender');
    }
}
