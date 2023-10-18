<?php

declare(strict_types=1);

namespace Tests\Browser\Pages;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Page;

class ServicingCalculatorPage extends Page
{
    public function url(): string
    {
        return route('inertia.servicing-calculator.index');
    }

    public function assert(Browser $browser): void
    {
        $browser
            ->assertUrlIs($this->url())
            ->assertSee('Consumer Servicing Calculator');
    }

    public function elements(): array
    {
        return [
            '@applicantsField' => '#applicantsField div:nth-child(2)',
            '@relationshipStatusField' => '#relationshipStatusField div:nth-child(2)',
            '@dependantCountField' => '#dependantCountField input',
            '@residentialStatusField' => '#residentialStatusField div.p-dropdown-trigger',
            '@residentialStatusFieldOption2' => '#residentialStatusField_2',
            '@stateField' => '#stateField div.p-dropdown-trigger',
            '@stateFieldOption2' => '#stateField_2',
            '@netMonthlyTotalIncomePrimaryApplicantField' => '#netMonthlyTotalIncomePrimaryApplicantField input',
            '@netMonthlyTotalIncomeSecondaryApplicantField' => '#netMonthlyTotalIncomeSecondaryApplicantField input',
            '@accommodationExpenseField' => '#accommodationExpenseField input',
            '@creditCardLimitField' => '#creditCardLimitField input',
            '@otherLiabilityExpensesField' => '#otherLiabilityExpensesField input',
            '@generalLivingDeclaredField' => '#generalLivingDeclaredField input',
            '@newCommitmentMonthlyPaymentField' => '#newCommitmentMonthlyPaymentField input',
            '@showPassOnlySwitch' => 'div.p-inputswitch',
        ];
    }
}
