<?php

declare(strict_types=1);

use App\Exceptions\UserException;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementFee;
use App\ReferralHubs\Actions\TerminateOwnedReferralHubAgreement;
use App\ReferralHubs\Exceptions\ReferralHubAgreementException;
use App\ReferralHubs\Mail\TerminateReferralHubAgreement as TerminateOwnedReferralHubAgreementMailable;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->agreementUser = User::factory()
        ->referralAgreementExecutor()
        ->withDefaultGroup()
        ->create();

    $this->hub = ReferralHub::factory()
        ->open()
        ->create();

    $this->hubAppManager = User::factory()
        ->groupAppManager()->active()
        ->referralAgreementExecutor()
        ->hasAttached($this->hub->group)
        ->create([
            'default_group_id' => $this->hub->group_id,
        ]);

    $this->agreement = ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->businessFunding()->percentage(), 'fees')
        ->has(ReferralHubAgreementFee::factory()->commercialAsset()->flatFee(), 'fees')
        ->has(ReferralHubAgreementFee::factory()->consumerAsset()->flatFee(), 'fees')
        ->has(ReferralHubAgreementFee::factory()->novatedLease()->flatFee(), 'fees')
        ->has(ReferralHubAgreementFee::factory()->personalLoan()->percentage(), 'fees')
        ->for($this->agreementUser->defaultGroup)
        ->for($this->hub)
        ->create();
});

describe(TerminateOwnedReferralHubAgreement::class, function () {
    it('throws if no default group', function () {
        $this->hubAppManager
            ->defaultGroup()
            ->associate(null)
            ->save();

        app(TerminateOwnedReferralHubAgreement::class)->__invoke(
            $this->hubAppManager->refresh(),
            $this->agreement
        );
    })->throws(UserException::class);

    it('throws if no executed agreement exists between both parties', function () {
        $this->agreement->delete();

        app(TerminateOwnedReferralHubAgreement::class)->__invoke(
            $this->hubAppManager,
            $this->agreement
        );
    })->throws(ReferralHubAgreementException::class);

    it('throws if no executors for the agreement party', function () {
        $this->agreementUser->userSetting()->update([
            'can_execute_referral_hub_agreement' => 0,
        ]);

        app(TerminateOwnedReferralHubAgreement::class)->__invoke(
            $this->hubAppManager,
            $this->agreement
        );
    })->throws(UserException::class);

    it('terminates an agreement', function () {
        Mail::fake();

        app(TerminateOwnedReferralHubAgreement::class)->__invoke(
            $this->hubAppManager,
            $this->agreement
        );

        expect($this->agreement->refresh())
            ->terminated_at->not->toBeNull()
            ->terminated_by_id->toEqual($this->hubAppManager->id);

        Mail::assertQueued(
            TerminateOwnedReferralHubAgreementMailable::class,
            function (TerminateOwnedReferralHubAgreementMailable $mailable) {
                expect($mailable)
                    ->referralHub->id->toBe($this->hub->id)
                    ->hasSubject('Referral Agreement Terminated | Asset Finance Exchange')
                    ->and($mailable)->assertSeeInHtml('Referral Agreement Terminated');

                return $mailable->hasTo($this->agreementUser->email, $this->agreementUser->name);
            }
        );
    });

    it('will not send an email if terminate mailable parameter is set to false', function () {
        Mail::fake();

        app(TerminateOwnedReferralHubAgreement::class)->__invoke(
            $this->hubAppManager,
            $this->agreement,
            sendTerminateMailable: false
        );

        expect($this->agreement->refresh())
            ->terminated_at->not->toBeNull()
            ->terminated_by_id->toEqual($this->hubAppManager->id);

        Mail::assertNotQueued(TerminateOwnedReferralHubAgreementMailable::class);
    });

    it('terminates a pending agreement', function () {
        Mail::fake();

        $this->agreement->update([
            'executed_at' => null,
            'executed_by_id' => null,
        ]);

        app(TerminateOwnedReferralHubAgreement::class)->__invoke(
            $this->hubAppManager,
            $this->agreement->refresh()
        );

        expect($this->agreement->refresh())
            ->terminated_at->not->toBeNull()
            ->terminated_by_id->toEqual($this->hubAppManager->id);

        Mail::assertQueued(
            TerminateOwnedReferralHubAgreementMailable::class,
            function (TerminateOwnedReferralHubAgreementMailable $mailable) {
                expect($mailable)
                    ->referralHub->id->toBe($this->hub->id)
                    ->hasSubject('Referral Agreement Terminated | Asset Finance Exchange')
                    ->and($mailable)->assertSeeInHtml('Referral Agreement Terminated');

                return $mailable->hasTo($this->agreementUser->email, $this->agreementUser->name);
            }
        );
    });
});
