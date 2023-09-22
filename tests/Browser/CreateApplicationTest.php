<?php

declare(strict_types=1);

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\Browser\Pages\CreateApplicationPage;
use Tests\TenantedDuskTestCase;

/**
 * @group Browser
 */
class CreateApplicationTest extends TenantedDuskTestCase
{
    /**
     * @test
     */
    public function it_creates_commercial_company_entity_application_for_logged_in_user_successfully(): void
    {
        $this->resolveActor('user')->userSetting()->update([
            'can_select_app_owner_own' => 1,
            'can_select_app_commercial_asset' => 1,
        ]);

        $this->browse(function (Browser $browser) {
            $browser
                ->loginAs($this->resolveActor('user'))
                ->visit(new CreateApplicationPage)
                ->assertSee('New Application')
                ->assertSee('Loan Type')
                ->assertSee('Please select type of loan:')
                ->assertSee('Commercial Asset')
                ->assertDontSee('Consumer Asset')
                ->assertDontSee('Business Funding')
                ->assertDontSee('Personal Loan')
                ->assertDontSee('Applicant Type')
                ->assertDontSee('Create Application')
                ->click('@commercial-asset')
                ->waitForText('Applicant Type')
                ->assertDontSee('Create Application')
                ->assertSee('I confirm that the asset being purchased is for more than 50% business use')
                ->click('@confirm-business-use')
                ->assertSee('Company Entity')
                ->assertSee('Partnership Entity')
                ->assertSee('Sole Trader')
                ->assertSee('Trust Company Trustee')
                ->assertSee('PAYG Chattel Mortgage')
                ->assertSee('Trust Individual Trustee')
                ->click('@company-entity')
                ->waitForText('Select Application Owner')
                ->assertSee('Me')
                ->assertSee('Another User')
                ->click('@me-owner-assignment')
                ->assertSee('Select Application Group')
                ->click('@group-select-owner-assignment')
                ->waitForText('testing-group')
                ->click('@testing-group-option')
                ->click('@create-application')
                ->waitUntilMissingText('New Application');
        });
    }

    /**
     * @test
     */
    public function it_creates_consumer_asset_application_for_logged_in_user_successfully(): void
    {
        $this->resolveActor('user')->userSetting()->update([
            'can_select_app_owner_own' => 1,
            'can_select_app_consumer_asset' => 1,
        ]);

        $this->browse(function (Browser $browser) {
            $browser
                ->loginAs($this->resolveActor('user'))
                ->visit(new CreateApplicationPage)
                ->assertSee('New Application')
                ->assertSee('Loan Type')
                ->assertSee('Please select type of loan:')
                ->assertSee('Consumer Asset')
                ->assertDontSee('Commercial Asset')
                ->assertDontSee('Business Funding')
                ->assertDontSee('Personal Loan')
                ->assertDontSee('Applicant Type')
                ->assertDontSee('Create Application')
                ->click('@consumer-asset')
                ->waitForText('Applicant Type')
                ->assertDontSee('Create Application')
                ->assertDontSee('I confirm that the asset being purchased is for more than 50% business use')
                ->assertSee('Individual Loan for Single Applicant')
                ->assertSee('Individual Loan & Non-Borrowing Spouse Single Applicant')
                ->assertSee('Joint Loan with Two Applicants')
                ->click('@individual-loan-for-single-applicant')
                ->waitForText('Select Application Owner')
                ->assertSee('Me')
                ->assertSee('Another User')
                ->click('@me-owner-assignment')
                ->assertSee('Select Application Group')
                ->click('@group-select-owner-assignment')
                ->waitForText('testing-group')
                ->click('@testing-group-option')
                ->click('@create-application')
                ->waitUntilMissingText('New Application');
        });
    }

    /**
     * @test
     */
    public function it_creates_consumer_asset_application_for_another_user_successfully(): void
    {
        $this->resolveActor('user')->userSetting()->update([
            'can_select_app_owner_others' => 1,
            'can_select_app_consumer_asset' => 1,
        ]);

        $this->browse(function (Browser $browser) {
            $browser
                ->loginAs($this->resolveActor('user'))
                ->visit(new CreateApplicationPage)
                ->assertSee('New Application')
                ->assertSee('Loan Type')
                ->assertSee('Please select type of loan:')
                ->assertSee('Consumer Asset')
                ->assertDontSee('Commercial Asset')
                ->assertDontSee('Business Funding')
                ->assertDontSee('Personal Loan')
                ->assertDontSee('Applicant Type')
                ->assertDontSee('Create Application')
                ->click('@consumer-asset')
                ->waitForText('Applicant Type')
                ->assertDontSee('Create Application')
                ->assertDontSee('I confirm that the asset being purchased is for more than 50% business use')
                ->assertSee('Individual Loan for Single Applicant')
                ->assertSee('Individual Loan & Non-Borrowing Spouse Single Applicant')
                ->assertSee('Joint Loan with Two Applicants')
                ->click('@individual-loan-for-single-applicant')
                ->waitForText('Select Application Owner')
                ->assertSee('Me')
                ->assertSee('Another User')
                ->assertSee('Select Application Group')
                ->click('@another-user-owner-assignment')
                ->click('@user-select-owner-assignment')
                ->waitForText('testing.user')
                ->click('@testing-user-option')
                ->click('@group-select-owner-assignment')
                ->waitForText('testing-group')
                ->click('@testing-group-option')
                ->click('@create-application')
                ->waitUntilMissingText('New Application');
        });
    }
}
