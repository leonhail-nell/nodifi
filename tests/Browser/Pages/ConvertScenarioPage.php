<?php

declare(strict_types=1);

namespace Tests\Browser\Pages;

use App\Models\Application\Application;
use Laravel\Dusk\Browser;
use Laravel\Dusk\Page;

class ConvertScenarioPage extends Page
{
    public function __construct(private Application $scenario)
    {
    }

    public function url(): string
    {
        return route('inertia.scenarios.convert.show', [
            'application' => $this->scenario->guid,
        ]);
    }

    public function assert(Browser $browser): void
    {
        $browser->assertUrlIs($this->url());
    }

    public function elements(): array
    {
        return [
            '@application-type' => '#convertScenarioApplicationType',
            '@convert' => '#convertScenarioSubmit',
            '@first-name' => '#convertScenarioFirstName',
            '@last-name' => '#convertScenarioLastName',
            '@email' => '#convertScenarioEmail',
            '@mobile' => '#convertScenarioMobile',
            '@person-type' => '#convertScenarioPersonType',
        ];
    }

    public function clickConvert(Browser $browser)
    {
        $browser->click('@convert');
    }

    public function fillApplicationType(Browser $browser, string $applicationType)
    {
        $browser
            ->click('@application-type')
            ->waitForTransition()
            ->clickLink($applicationType, 'li')
            ->waitForTransition();
    }

    public function fillPersonType(Browser $browser, string $personType)
    {
        $browser
            ->click('@person-type')
            ->waitForTransition()
            ->clickLink($personType, 'li')
            ->waitForTransition();
    }

    public function fillFirstName(Browser $browser, string $firstName)
    {
        $browser->type('@first-name', $firstName);
    }

    public function fillLastName(Browser $browser, string $lastName)
    {
        $browser->type('@last-name', $lastName);
    }

    public function fillEmail(Browser $browser, string $email)
    {
        $browser->type('@email', $email);
    }

    public function fillMobile(Browser $browser, string $mobile)
    {
        $browser->type('@mobile', $mobile);
    }
}
