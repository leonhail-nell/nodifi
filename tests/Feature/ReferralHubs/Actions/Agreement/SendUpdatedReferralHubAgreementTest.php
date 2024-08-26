<?php

declare(strict_types=1);

use App\Exceptions\UserException;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementFee;
use App\ReferralHubs\Actions\Agreement\SendUpdatedReferralHubAgreement;
use App\ReferralHubs\Mail\UpdatedReferralHubAgreement as UpdatedReferralHubAgreementMailable;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->group = Group::factory()->create();

    $this->group->users()->saveMany([
        $this->executor = User::factory()->referralAgreementExecutor()->create([
            'default_group_id' => $this->group->id,
        ]),
    ]);

    $this->user = User::factory()->create([
        'default_group_id' => $this->group->id,
    ]);

    $this->hub = ReferralHub::factory()->open()->create();

    $this->agreement = ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->businessFunding()->percentage(), 'fees')
        ->for($this->group)
        ->for($this->hub)
        ->create();
});

describe(SendUpdatedReferralHubAgreement::class, function () {
    it('throws if no available executors within your group', function () {
        app(SendUpdatedReferralHubAgreement::class)->__invoke(
            Group::factory()->create(),
            $this->hub,
        );
    })->throws(UserException::class, 'No agreement executors available within your group.');

    it('will queue the email to the executors of the group', function () {
        Mail::fake();

        app(SendUpdatedReferralHubAgreement::class)->__invoke($this->group, $this->hub);

        Mail::assertQueued(
            UpdatedReferralHubAgreementMailable::class,
            function (UpdatedReferralHubAgreementMailable $mailable) {
                expect($mailable)
                    ->requestedBy->id->toBe($this->executor->id)
                    ->referralHub->toBe($this->hub)
                    ->hasSubject('Referral Agreement for Approval | Asset Finance Exchange')
                    ->and($mailable)->assertSeeInHtml('View Agreement');

                return $mailable->hasTo($this->executor->email, $this->executor->name);
            }
        );
    });
});
