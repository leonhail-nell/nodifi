<?php

declare(strict_types=1);

namespace Tests\Browser\Pages;

use App\Enums\Scenarios\ScenarioType;
use Laravel\Dusk\Browser;
use Laravel\Dusk\Page;

class CreateScenarioPage extends Page
{
    public function url(): string
    {
        return route('inertia.scenarios.create');
    }

    public function assert(Browser $browser): void
    {
        $browser
            ->assertUrlIs($this->url())
            ->assertTitle('New Scenario - Nodifi');
    }

    public function elements(): array
    {
        return [
            '@prev-step' => '#createScenarioPreviousStep',
            '@next-step' => '#selectScenarioTypeNextStep',
            '@submit-step' => '#customerDetailsNextStep',
            '@own-assignment' => '#ownerAssignment div[aria-label="Me"]',
            '@other-assignment' => '#ownerAssignment div[aria-label="Other User"]',
            '@group-select-owner-assignment' => '.group-select-input',
            '@group-select-filter-input' => '.group-select-filter-input',
            '@second-group-option' => '#secondGroupOption',
            '@user-select-owner-assignment' => '.user-select-input',
            '@user-select-filter-input' => '.user-select-filter-input',
            '@other-user-option' => '#otherUserOption',
            '@consumer' => '#consumer',
            '@commercial' => '#commercial',
            '@name' => '#scenarioName',
            '@abn' => '#scenarioAbn',
            '@gst-yes' => '#scenarioGst div[aria-label="Yes"]',
            '@gst-no' => '#scenarioGst div[aria-label="No"]',
            '@finances' => '#scenarioFinances',
            '@description' => '#scenarioDescription',
            '@strengths' => '#scenarioStrengths',
            '@concerns' => '#scenarioConcerns',
            '@notes' => '#scenarioNotes',
        ];
    }

    public function selectScenarioType(Browser $browser, ScenarioType $scenarioType)
    {
        $browser
            ->click($scenarioType === ScenarioType::Consumer ? '@consumer' : '@commercial')
            ->waitForTransition();
    }

    public function doCommercialForm(
        Browser $browser,
        string $name,
        string $abn,
        bool $gst,
        string $finances,
        string $description,
        string $strengths,
        string $concerns,
        string $notes,
    ) {
        $browser
            ->type('@name', $name)
            ->type('@abn', $abn)
            ->type('@description', $description)
            ->type('@finances', $finances)
            ->type('@strengths', $strengths)
            ->type('@concerns', $concerns)
            ->type('@notes', $notes)
            ->scrollIntoView('@name')
            ->click($gst ? '@gst-yes' : '@gst-no')
            ->scrollIntoView('@submit-step')
            ->pause(500)
            ->click('@submit-step');
    }

    public function doConsumerForm(
        Browser $browser,
        string $name,
        string $description,
        string $strengths,
        string $concerns,
        string $notes,
    ) {
        $browser
            ->type('@name', $name)
            ->type('@description', $description)
            ->type('@strengths', $strengths)
            ->type('@concerns', $concerns)
            ->type('@notes', $notes)
            ->scrollIntoView('@submit-step')
            ->pause(500)
            ->click('@submit-step');
    }

    public function selectGroup(
        Browser $browser,
        string $group,
    ) {
        $browser->click('@group-select-owner-assignment')
            ->waitForTransition()
            ->type('@group-select-filter-input', $group)
            ->waitForTransition()
            ->click('@second-group-option')
            ->waitForTransition();
    }

    public function selectUser(
        Browser $browser,
        string $user,
    ) {
        $browser->click('@user-select-owner-assignment')
            ->waitForTransition()
            ->type('@user-select-filter-input', $user)
            ->waitForTransition()
            ->click('@other-user-option')
            ->waitForTransition();
    }
}
