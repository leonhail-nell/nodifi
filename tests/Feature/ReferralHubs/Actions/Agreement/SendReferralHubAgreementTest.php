<?php

declare(strict_types=1);

use App\Exceptions\UserException;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\ReferralHubs\Actions\Agreement\SendReferralHubAgreement;
use App\ReferralHubs\Mail\SendReferralHubAgreement as SendReferralHubAgreementMailable;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $group = Group::factory()->create();

    $group->users()->saveMany([
        $this->user = User::factory()->groupAppManager()->create([
            'default_group_id' => $group->id,
        ]),
    ]);

    $this->hub = ReferralHub::factory()->open()->create();
});

describe(SendReferralHubAgreement::class, function () {
    it('throws if no default group', function () {
        app(SendReferralHubAgreement::class)->__invoke(
            User::factory()->groupAppManager()->create([
                'default_group_id' => null,
            ]),
            $this->hub,
        );
    })->throws(UserException::class);

    it('will queue mail to the principals in the group', function () {
        Mail::fake();

        $this->user->defaultGroup()->update(['crm' => null]);

        app(SendReferralHubAgreement::class)->__invoke($this->user, $this->hub);

        Mail::assertQueued(
            SendReferralHubAgreementMailable::class,
            function (SendReferralHubAgreementMailable $mailable) {
                expect($mailable)
                    ->referredBy->toBe($this->user)
                    ->referralHub->toBe($this->hub)
                    ->hasSubject('Referral Agreement for Approval | Asset Finance Exchange')
                    ->and($mailable)->assertSeeInHtml('View Agreement');

                return $mailable->hasTo($this->user->email, $this->user->name);
            }
        );
    });

    it('will queue the request email to the principals in the group when their crm is set to MyCRM', function () {
        Mail::fake();

        app(SendReferralHubAgreement::class)->__invoke($this->user, $this->hub);

        Mail::assertQueued(
            SendReferralHubAgreementMailable::class,
            function (SendReferralHubAgreementMailable $mailable) {
                expect($mailable)
                    ->referredBy->toBe($this->user)
                    ->referralHub->toBe($this->hub)
                    ->hasSubject('Referral Agreement Request | Asset Finance Exchange')
                    ->and($mailable)->assertSeeInHtml('Please sign into MyCRM to view the asset finance exchange marketplace.')
                    ->and($mailable)->assertSeeInHtml('Go To MyCRM');

                return $mailable->hasTo($this->user->email, $this->user->name);
            }
        );
    });
});
