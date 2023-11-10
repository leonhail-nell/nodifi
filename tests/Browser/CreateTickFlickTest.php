<?php

declare(strict_types=1);

namespace Tests\Browser;

use App\Models\Application\Group;
use Laravel\Dusk\Browser;
use Tests\Browser\Pages\CreateTicknFlickPage;
use Tests\TenantedDuskTestCase;

/**
 * @group Browser
 */
class CreateTickFlickTest extends TenantedDuskTestCase
{
    /**
     * @test
     */
    public function it_creates_consumer_asset_tick_n_flick_for_registered_user(): void
    {
        $this->resolveActor('user')->userSetting()->update([
            'can_select_app_owner_own' => 1,
            'can_select_tnf' => 1,
        ]);

        $otherGroup = Group::factory()->create([
            'name' => 'Second Group',
            'slug' => 'Second Group',
        ]);

        $this->resolveActor('user')->groups()->save($otherGroup);

        $this->browse(function (Browser $browser) use ($otherGroup) {
            $browser
                ->loginAs($this->resolveActor('user'))
                ->visit(new CreateTicknFlickPage)
                ->waitForTransition()
                ->assertSee('New Tick’n’Flick')
                ->assertSee('Application Owner')
                ->assertSee('Owner')
                ->assertSee('Me')
                ->assertSee('Other User')
                ->assertSee('Group')
                ->assertSee('Select Group')
                ->assertSee('Loan Type')
                ->assertSee('Commercial Asset')
                ->assertSee('Business Funding')
                ->assertSee('Consumer Asset')
                ->assertSee('Personal Loan')
                ->assertSee('Acknowledgement')
                ->assertSee('Please answer the following questions to proceed with the Tick n Flick process')
                ->assertSee('The customer is aware I am making this referral to Nodifi and that they will be receiving an SMS from Nodifi requesting digital privacy consent')
                ->assertSee('I have not quoted any rates, repayments, or lender recommendations to the client')
                ->selectGroup($otherGroup->name)
                ->assertSee($otherGroup->name)
                ->click('@consumer-asset')
                ->assertDontSee('I confirm that the asset being purchased is for more than 50% business use')
                ->scrollIntoView('@acknowledgement-1')
                ->click('@acknowledgement-1')
                ->waitForTransition()
                ->click('@acknowledgement-2')
                ->waitForTransition()
                ->waitUntilMissing('@next-step .p-disabled', 2)
                ->scrollIntoView('@next-step')
                ->waitForTransition()
                ->click('@next-step')
                ->waitForTransition()
                ->fillCustomerDetailsForm(
                    fisrtName: '',
                    lastName: '',
                    mobile: '',
                    otherPhone: '',
                    email: '',
                    notes: '',
                )
                ->assertSee('Please enter your firstname.')
                ->assertSee('Please enter your lastname.')
                ->assertSee('Please your mobile number.')
                ->assertSee('Please your email address.')
                ->assertSee('Please enter submission notes between 100 and 500 characters.')
                ->fillCustomerDetailsForm(
                    fisrtName: 'bar',
                    lastName: 'foo',
                    mobile: '042',
                    otherPhone: '',
                    email: 'test@gmail',
                    notes: 'foooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooo',
                )
                ->assertSee('Please enter a 10 digit mobile number.')
                ->assertSee('Please enter a valid email address.')
                ->fillCustomerDetailsForm(
                    fisrtName: 'bar',
                    lastName: 'foo',
                    mobile: '0423443444',
                    otherPhone: '',
                    email: 'foo@gmail.com',
                    notes: 'foooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooo',
                )
                ->waitUntilMissing('@create-tnf')
                ->waitForTransition()
                ->assertSee('Summary')
                ->assertSee('Information included in the referral.')
                ->assertSee('Send Referral')
                ->assertSee('Your Referral has been sent to us')
                ->assertSee('Invite Applicant To Edit')
                ->assertSee('We have emailed an invitation to the primary applicant, to give them access to this application');
        });
    }

    /**
     * @test
     */
    public function it_creates_commercial_asset_tick_n_flick_for_registered_user(): void
    {
        $this->resolveActor('user')->userSetting()->update([
            'can_select_app_owner_own' => 1,
            'can_select_tnf' => 1,
        ]);

        $otherGroup = Group::factory()->create([
            'name' => 'Second Group',
            'slug' => 'Second Group',
        ]);

        $this->resolveActor('user')->groups()->save($otherGroup);

        $this->browse(function (Browser $browser) use ($otherGroup) {
            $browser
                ->loginAs($this->resolveActor('user'))
                ->visit(new CreateTicknFlickPage)
                ->waitForTransition()
                ->assertSee('New Tick’n’Flick')
                ->assertSee('Application Owner')
                ->assertSee('Owner')
                ->assertSee('Me')
                ->assertSee('Other User')
                ->assertSee('Group')
                ->assertSee('Select Group')
                ->assertSee('Loan Type')
                ->assertSee('Commercial Asset')
                ->assertSee('Business Funding')
                ->assertSee('Consumer Asset')
                ->assertSee('Personal Loan')
                ->assertSee('Acknowledgement')
                ->assertSee('Please answer the following questions to proceed with the Tick n Flick process')
                ->assertSee('The customer is aware I am making this referral to Nodifi and that they will be receiving an SMS from Nodifi requesting digital privacy consent')
                ->assertSee('I have not quoted any rates, repayments, or lender recommendations to the client')
                ->selectGroup($otherGroup->name)
                ->assertSee($otherGroup->name)
                ->click('@commercial-asset')
                ->assertSee('I confirm that the asset being purchased is for more than 50% business use')
                ->scrollIntoView('@confirm-business-use')
                ->click('@confirm-business-use')
                ->scrollIntoView('@acknowledgement-1')
                ->click('@acknowledgement-1')
                ->waitForTransition()
                ->click('@acknowledgement-2')
                ->waitForTransition()
                ->waitUntilMissing('@next-step .p-disabled', 2)
                ->scrollIntoView('@next-step')
                ->waitForTransition()
                ->click('@next-step')
                ->waitForTransition()
                ->fillCustomerDetailsForm(
                    fisrtName: '',
                    lastName: '',
                    mobile: '',
                    otherPhone: '',
                    email: '',
                    notes: '',
                )
                ->assertSee('Please enter your firstname.')
                ->assertSee('Please enter your lastname.')
                ->assertSee('Please your mobile number.')
                ->assertSee('Please your email address.')
                ->assertSee('Please enter submission notes between 100 and 500 characters.')
                ->fillCustomerDetailsForm(
                    fisrtName: 'bar',
                    lastName: 'foo',
                    mobile: '042',
                    otherPhone: '',
                    email: 'test@gmail',
                    notes: 'foooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooo',
                )
                ->assertSee('Please enter a 10 digit mobile number.')
                ->assertSee('Please enter a valid email address.')
                ->fillCustomerDetailsForm(
                    fisrtName: 'bar',
                    lastName: 'foo',
                    mobile: '0423443444',
                    otherPhone: '',
                    email: 'foo@gmail.com',
                    notes: 'foooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooo',
                )
                ->waitUntilMissing('@create-tnf')
                ->waitForTransition()
                ->assertSee('Summary')
                ->assertSee('Information included in the referral.')
                ->assertSee('Send Referral')
                ->assertSee('Your Referral has been sent to us')
                ->assertSee('Invite Applicant To Edit')
                ->assertSee('We have emailed an invitation to the primary applicant, to give them access to this application');
        });
    }

    /**
     * @test
     */
    public function it_creates_commercial_asset_tick_n_flick_for_other_user(): void
    {
        $this->resolveActor('admin')->userSetting()->update([
            'can_select_app_owner_own' => 1,
            'can_select_app_owner_others' => 1,
            'can_select_tnf' => 1,
        ]);

        $otherGroup = Group::factory()->create([
            'name' => 'Second Group',
            'slug' => 'Second Group',
        ]);

        $otherUser = $this->resolveActor('admin')->factory()->active()->create([
            'first_name' => 'Other user',
            'last_name' => 'Other user',
            'username' => 'Other user',
        ]);

        $otherUser->groups()->save($otherGroup);
        $this->resolveActor('admin')->groups()->save($otherGroup);

        $this->browse(function (Browser $browser) use ($otherGroup, $otherUser) {
            $browser
                ->loginAs($this->resolveActor('admin'))
                ->visit(new CreateTicknFlickPage)
                ->waitForTransition()
                ->assertSee('New Tick’n’Flick')
                ->assertSee('Application Owner')
                ->assertSee('Owner')
                ->assertSee('Me')
                ->assertSee('Other User')
                ->assertSee('Group')
                ->assertSee('Select Group')
                ->assertSee('Loan Type')
                ->assertSee('Commercial Asset')
                ->assertSee('Business Funding')
                ->assertSee('Consumer Asset')
                ->assertSee('Personal Loan')
                ->assertSee('Acknowledgement')
                ->assertSee('Please answer the following questions to proceed with the Tick n Flick process')
                ->assertSee('The customer is aware I am making this referral to Nodifi and that they will be receiving an SMS from Nodifi requesting digital privacy consent')
                ->assertSee('I have not quoted any rates, repayments, or lender recommendations to the client')
                ->click('@other-assignment')
                ->assertSee('Other User')
                ->assertSee('Select User')
                ->selectGroup($otherGroup->name)
                ->assertSee($otherGroup->name)
                ->selectUser($otherUser->username)
                ->assertSee($otherUser->username)
                ->click('@commercial-asset')
                ->assertSee('I confirm that the asset being purchased is for more than 50% business use')
                ->scrollIntoView('@confirm-business-use')
                ->click('@confirm-business-use')
                ->scrollIntoView('@acknowledgement-1')
                ->click('@acknowledgement-1')
                ->waitForTransition()
                ->click('@acknowledgement-2')
                ->waitForTransition()
                ->waitUntilMissing('@next-step .p-disabled', 2)
                ->scrollIntoView('@next-step')
                ->waitForTransition()
                ->click('@next-step')
                ->waitForTransition()
                ->fillCustomerDetailsForm(
                    fisrtName: '',
                    lastName: '',
                    mobile: '',
                    otherPhone: '',
                    email: '',
                    notes: '',
                )
                ->assertSee('Please enter your firstname.')
                ->assertSee('Please enter your lastname.')
                ->assertSee('Please your mobile number.')
                ->assertSee('Please your email address.')
                ->assertSee('Please enter submission notes between 100 and 500 characters.')
                ->fillCustomerDetailsForm(
                    fisrtName: 'bar',
                    lastName: 'foo',
                    mobile: '042',
                    otherPhone: '',
                    email: 'test@gmail',
                    notes: 'foooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooo',
                )
                ->assertSee('Please enter a 10 digit mobile number.')
                ->assertSee('Please enter a valid email address.')
                ->fillCustomerDetailsForm(
                    fisrtName: 'bar',
                    lastName: 'foo',
                    mobile: '0423443444',
                    otherPhone: '',
                    email: 'foo@gmail.com',
                    notes: 'foooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooofoooooofooooofoooo',
                )
                ->waitUntilMissing('@create-tnf')
                ->waitForTransition()
                ->assertSee('Summary')
                ->assertSee('Information included in the referral.')
                ->assertSee('Send Referral')
                ->assertSee('Your Referral has been sent to us')
                ->assertSee('Invite Applicant To Edit')
                ->assertSee('We have emailed an invitation to the primary applicant, to give them access to this application');
        });
    }
}
