<?php

namespace Tests\Browser\Pages;

use App\Models\Application\Application;
use Laravel\Dusk\Browser;
use Laravel\Dusk\Page;

class WithdrawApplicationPage extends Page
{
    public function __construct(
        private Application $application,
    ) {
    }

    public function url(): string
    {
        return route('inertia.applications.withdraw.show', [
            'application' => $this->application->guid,
        ]);
    }

    public function assert(Browser $browser): void
    {
        $browser->assertUrlIs($this->url());
    }

    public function elements(): array
    {
        return [
            '@withdraw' => '#withdrawApplicationSubmit',
            '@back' => '#withdrawApplicationGoBack',
            '@message' => '#withdrawApplicationMessage',
        ];
    }

    public function fillMessage(Browser $browser, string $message): void
    {
        $browser->type('@message', $message);
    }

    public function clickWithdraw(Browser $browser): void
    {
        $browser->click('@withdraw');
    }
}
