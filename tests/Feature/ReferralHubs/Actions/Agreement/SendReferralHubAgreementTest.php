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

        app(SendReferralHubAgreement::class)->__invoke($this->user, $this->hub);

        Mail::assertQueued(
            SendReferralHubAgreementMailable::class,
            function (SendReferralHubAgreementMailable $mailable) {
                return $mailable->hasTo($this->user->email, $this->user->name);
            }
        );
    });
});
