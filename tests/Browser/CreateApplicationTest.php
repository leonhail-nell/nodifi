<?php

declare(strict_types=1);

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Browser\Pages\CreateApplicationPage;
use Tests\TenantedDuskTestCase;

#[Group('Browser')]
class CreateApplicationTest extends TenantedDuskTestCase
{
    #[Test]
    public function it_creates_commercial_company_entity_application_for_logged_in_user_successfully(): void
    {
        $this->resolveActor('user')->userSetting()->update([
            'can_select_app_owner_own' => 1,
            'can_select_app_commercial_asset' => 1,
        ]);

        $this->browse(function (Browser $browser) {
            $browser
                ->loginAs($this->resolveActor('user'))
                ->visit(new CreateApplicationPage())
                ->assertSee('New Application')
                ->assertSee('Application Owner')
                ->assertSee('Owner')
                ->assertSee('Group')
                ->assertSee('Me')
                ->assertSee('Other User')
                ->waitForText('Testing Group')
                ->assertSee('Testing Group')
                ->assertSee('Loan Type')
                ->assertSee('Commercial Asset')
                ->assertDontSee('Consumer Asset')
                ->assertDontSee('Business Funding')
                ->assertDontSee('Personal Loan')
                ->assertDontSee('Applicant Type')
                ->click('@commercial-asset')
                ->waitForText('Applicant Type')
                ->assertSee('I confirm that the asset being purchased is for more than 50% business use')
                ->click('@confirm-business-use')
                ->assertSee('Company Entity')
                ->assertSee('Partnership Entity')
                ->assertSee('Sole Trader')
                ->assertSee('Trust Company Trustee')
                ->assertSee('PAYG Chattel Mortgage')
                ->assertSee('Trust Individual Trustee')
                ->scrollIntoView('@company-entity')
                ->click('@company-entity')
                ->scrollIntoView('@create-application')
                ->click('@create-application')
                ->waitUntilMissingText('New Application');
        });
    }

    #[Test]
    public function it_creates_consumer_asset_application_for_logged_in_user_successfully(): void
    {
        $this->resolveActor('user')->userSetting()->update([
            'can_select_app_owner_own' => 1,
            'can_select_app_consumer_asset' => 1,
        ]);

        $this->browse(function (Browser $browser) {
            $browser
                ->loginAs($this->resolveActor('user'))
                ->visit(new CreateApplicationPage())
                ->assertSee('New Application')
                ->assertSee('Application Owner')
                ->assertSee('Owner')
                ->assertSee('Group')
                ->assertSee('Me')
                ->assertSee('Other User')
                ->waitForText('Testing Group')
                ->assertSee('Testing Group')
                ->assertSee('Loan Type')
                ->assertSee('Consumer Asset')
                ->assertDontSee('Commercial Asset')
                ->assertDontSee('Business Funding')
                ->assertDontSee('Personal Loan')
                ->assertDontSee('Applicant Type')
                ->click('@consumer-asset')
                ->waitForText('Applicant Type')
                ->assertDontSee('I confirm that the asset being purchased is for more than 50% business use')
                ->assertDontSee('Company Entity')
                ->assertDontSee('Partnership Entity')
                ->assertDontSee('Sole Trader')
                ->assertDontSee('Trust Company Trustee')
                ->assertDontSee('PAYG Chattel Mortgage')
                ->assertDontSee('Trust Individual Trustee')
                ->assertSee('Individual Loan for Single Applicant')
                ->assertSee('Individual Loan & Non-Borrowing Spouse Single Applicant')
                ->assertSee('Joint Loan with Two Applicants')
                ->scrollIntoView('@individual-loan-for-single-applicant')
                ->click('@individual-loan-for-single-applicant')
                ->scrollIntoView('@create-application')
                ->click('@create-application')
                ->waitUntilMissingText('New Application');
        });
    }

    #[Test]
    public function it_creates_consumer_asset_application_for_another_user_successfully(): void
    {
        $this->resolveActor('user')->userSetting()->update([
            'can_select_app_owner_others' => 1,
            'can_select_app_consumer_asset' => 1,
        ]);

        $this->browse(function (Browser $browser) {
            $browser
                ->loginAs($this->resolveActor('user'))
                ->visit(new CreateApplicationPage())
                ->assertSee('New Application')
                ->assertSee('Application Owner')
                ->assertSee('Owner')
                ->assertSee('Group')
                ->assertSee('Me')
                ->assertSee('Other User')
                ->click('@owner-assignment')
                ->waitForText('Other User')
                ->waitForText('Testing Group')
                ->waitForText('testing.user')
                ->assertSee('Consumer Asset')
                ->assertDontSee('Commercial Asset')
                ->assertDontSee('Business Funding')
                ->assertDontSee('Personal Loan')
                ->click('@consumer-asset')
                ->waitForText('Applicant Type')
                ->assertDontSee('I confirm that the asset being purchased is for more than 50% business use')
                ->assertDontSee('Company Entity')
                ->assertDontSee('Partnership Entity')
                ->assertDontSee('Sole Trader')
                ->assertDontSee('Trust Company Trustee')
                ->assertDontSee('PAYG Chattel Mortgage')
                ->assertDontSee('Trust Individual Trustee')
                ->assertSee('Individual Loan for Single Applicant')
                ->assertSee('Individual Loan & Non-Borrowing Spouse Single Applicant')
                ->assertSee('Joint Loan with Two Applicants')
                ->scrollIntoView('@individual-loan-for-single-applicant')
                ->click('@individual-loan-for-single-applicant')
                ->scrollIntoView('@create-application')
                ->click('@create-application')
                ->waitUntilMissingText('New Application');
        });
    }
}
