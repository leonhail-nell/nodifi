<?php

declare(strict_types=1);

namespace Tests\Browser\Pages;

use Laravel\Dusk\Browser;
use Laravel\Dusk\Page;

class CreateApplicationPage extends Page
{
    public function url(): string
    {
        return route('inertia.applications.create');
    }

    public function assert(Browser $browser): void
    {
        $browser
            ->assertUrlIs($this->url())
            ->assertTitle('Create Application - Nodifi');
    }

    public function elements(): array
    {
        return [
            '@create-application' => '#createApplication',
            '@commercial-asset' => '#commercialAsset',
            '@consumer-asset' => '#consumerAsset',
            '@business-funding' => '#businessFunding',
            '@personal-loan' => '#personalLoan',
            '@confirm-business-use' => '#confirmBusinessUse',
            '@company-entity' => '#companyEntity',
            '@partnership-entity' => '#partnershipEntity',
            '@sole-trader' => '#soleTrader',
            '@trust-company-trustee' => '#trustCompanyTrustee',
            '@payg-chattel-mortgage' => '#paygChattelMortgage',
            '@trust-individual-trustee' => '#trustIndividualTrustee',
            '@individual-loan-for-single-applicant' => '#individualLoanForSingleApplicant',
            '@me-owner-assignment' => '#me',
            '@another-user-owner-assignment' => '#anotherUser',
            '@group-select-owner-assignment' => '.group-select-input',
            '@user-select-owner-assignment' => '.user-select-input',
            '@testing-user-option' => '#testingUserOption',
            '@testing-group-option' => '#testingGroupOption',
            '@create-application' => '#createApplication',
        ];
    }
}
