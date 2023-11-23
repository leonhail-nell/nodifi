<?php

declare(strict_types=1);

namespace Tests\Browser\Pages;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Page;

class CreateTicknFlickPage extends Page
{
    public function url(): string
    {
        return route('inertia.tickflick.index');
    }

    public function assert(Browser $browser): void
    {
        $browser
            ->assertUrlIs($this->url())
            ->assertTitle('New Tick n Flick - Nodifi');
    }

    public function elements(): array
    {
        return [
            '@prev-step' => '#createTicknFlickPreviousStep',
            '@next-step' => '#nextStep',
            '@create-tnf' => '#createTickNFlickStep',
            '@start-again' => '#startAgainStep',
            '@own-assignment' => '#ownerAssignment div[aria-label="Me"]',
            '@other-assignment' => '#ownerAssignment div[aria-label="Other User"]',
            '@group-select-owner-assignment' => '.group-select-input',
            '@group-select-filter-input' => '.group-select-filter-input',
            '@second-group-option' => '#secondGroupOption',
            '@user-select-owner-assignment' => '.user-select-input',
            '@user-select-filter-input' => '.user-select-filter-input',
            '@other-user-option' => '#otherUserOption',
            '@firstname' => '#tnfFirstname',
            '@lastname' => '#tnfLastname',
            '@mobile-number' => '#tnfMobileNumber',
            '@other-phone-number' => '#tnfOtherPhoneNumber',
            '@email' => '#tnfEmail',
            '@notes' => '#tnfNotes',
            '@consumer-asset' => '#consumerAsset',
            '@personal-loan' => '#personalLoan',
            '@commercial-asset' => '#commercialAsset',
            '@business-funding' => '#businessFunding',
            '@confirm-business-use' => '#confirmBusinessUseCheckBox',
            '@acknowledgement-1' => '#acknowledgement1CheckBox',
            '@acknowledgement-2' => '#acknowledgement2CheckBox',
        ];
    }

    public function fillCustomerDetailsForm(
        Browser $browser,
        string $fisrtName,
        string $lastName,
        string $mobile,
        string $otherPhone,
        string $email,
        string $notes,
    ) {
        $browser
            ->scrollIntoView('@firstname')
            ->waitForTransition()
            ->type('@firstname', $fisrtName)
            ->type('@lastname', $lastName)
            ->clear('@mobile-number')
            ->typeSlowly('@mobile-number', $mobile)
            ->clear('@other-phone-number')
            ->typeSlowly('@other-phone-number', $otherPhone)
            ->type('@email', $email)
            ->type('@notes', $notes)
            ->scrollIntoView('@create-tnf')
            ->waitForTransition()
            ->click('@create-tnf')
            ->waitForTransition();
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
