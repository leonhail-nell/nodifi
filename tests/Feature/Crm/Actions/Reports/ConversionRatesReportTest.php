<?php

declare(strict_types=1);

use App\Crm\Actions\Reports\ConversionRatesReport;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('returns new-to-settled deals', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $settled = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $settled->update([
        'status' => ApplicationStatus::closedWon(),
    ]);

    $lost = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $lost->update([
        'status' => ApplicationStatus::closedLost(),
    ]);

    expect(app(ConversionRatesReport::class)->__invoke(
        brokerGroup: $user->defaultGroup
    ))
        // Half the deals have been settled - 50%.
        ->{0}->toBe(['New to Settled', 0.5]);
});

it('excludes applications that were closed more than 90 days ago', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $settled = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $settled->update([
        'status' => ApplicationStatus::closedWon(),
    ]);

    $lost = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    Date::setTestNow('2021-01-01');
    $lost->update([
        'status' => ApplicationStatus::closedLost(),
    ]);
    Date::setTestNow('2021-04-02');

    expect(app(ConversionRatesReport::class)->__invoke(
        brokerGroup: $user->defaultGroup
    ))
        // All the deals have been settled - 100%.
        ->{0}->toBe(['New to Settled', 1.0]);
});

it('returns new-to-review deals', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $settled = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $settled->update([
        'status' => ApplicationStatus::closedWon(),
    ]);

    $lostAfterReview = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $lostAfterReview->update([
        'status' => ApplicationStatus::review(),
    ]);
    $lostAfterReview->update([
        'status' => ApplicationStatus::closedLost(),
    ]);

    $lostBeforeReview = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $lostBeforeReview->update([
        'status' => ApplicationStatus::closedLost(),
    ]);

    expect(app(ConversionRatesReport::class)->__invoke(
        brokerGroup: $user->defaultGroup
    ))
        // Two thirds of the deals have been won after review - 66%.
        ->{1}->toBe(['New to Review', 0.6666666666666666]);
});

it('excludes old applications fro new-to-review deals', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    $settled = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $settled->update([
        'status' => ApplicationStatus::closedWon(),
    ]);

    $lostAfterReview = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $lostAfterReview->update([
        'status' => ApplicationStatus::review(),
    ]);
    Date::setTestNow('2021-01-01');
    $lostAfterReview->update([
        'status' => ApplicationStatus::closedLost(),
    ]);
    Date::setTestNow('2021-04-02');

    $lostBeforeReview = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $lostBeforeReview->update([
        'status' => ApplicationStatus::closedLost(),
    ]);

    expect(app(ConversionRatesReport::class)->__invoke(
        brokerGroup: $user->defaultGroup
    ))
        // Half the deals have been lost after review - 50%.
        ->{1}->toBe(['New to Review', 0.5]);
});

it('returns review-to-submitted deals', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    // Went through submitted then settled - counted in both reviewed and submitted.
    $settledAfterSubmitted = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $settledAfterSubmitted->update(['status' => ApplicationStatus::submitted()]);
    $settledAfterSubmitted->update(['status' => ApplicationStatus::closedWon()]);

    // Went through review but not submitted - counted in reviewed only.
    $lostAfterReview = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $lostAfterReview->update(['status' => ApplicationStatus::review()]);
    $lostAfterReview->update(['status' => ApplicationStatus::closedLost()]);

    // Closed without review - counted in neither.
    $lostBeforeReview = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $lostBeforeReview->update(['status' => ApplicationStatus::closedLost()]);

    expect(app(ConversionRatesReport::class)->__invoke(
        brokerGroup: $user->defaultGroup
    ))
        // One of two reviewed deals reached submitted - 50%.
        ->{2}->toBe(['Review to Submitted', 0.5]);
});

it('excludes old applications from review-to-submitted deals', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    // Settled recently - counted in both reviewed and submitted.
    $settledAfterSubmitted = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $settledAfterSubmitted->update(['status' => ApplicationStatus::submitted()]);
    $settledAfterSubmitted->update(['status' => ApplicationStatus::closedWon()]);

    // Went through review but was closed more than 90 days ago - excluded.
    $lostAfterReview = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $lostAfterReview->update(['status' => ApplicationStatus::review()]);
    Date::setTestNow('2021-01-01');
    $lostAfterReview->update(['status' => ApplicationStatus::closedLost()]);
    Date::setTestNow('2021-04-02');

    // Closed recently without review - counted in neither.
    $lostBeforeReview = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $lostBeforeReview->update(['status' => ApplicationStatus::closedLost()]);

    expect(app(ConversionRatesReport::class)->__invoke(
        brokerGroup: $user->defaultGroup
    ))
        // The only reviewed deal also reached submitted - 100%.
        ->{2}->toBe(['Review to Submitted', 1.0]);
});

it('returns approved-to-settled deals', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    // Went through approved then settled - counted in both approved and won.
    $settledAfterApproved = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $settledAfterApproved->update(['status' => ApplicationStatus::approved()]);
    $settledAfterApproved->update(['status' => ApplicationStatus::closedWon()]);

    // Went through approved but was lost - counted in approved only.
    $lostAfterApproved = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $lostAfterApproved->update(['status' => ApplicationStatus::approved()]);
    $lostAfterApproved->update(['status' => ApplicationStatus::closedLost()]);

    // Closed without reaching approved - counted in neither.
    $lostBeforeApproved = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $lostBeforeApproved->update(['status' => ApplicationStatus::review()]);
    $lostBeforeApproved->update(['status' => ApplicationStatus::closedLost()]);

    expect(app(ConversionRatesReport::class)->__invoke(
        brokerGroup: $user->defaultGroup
    ))
        // One of two approved deals was settled - 50%.
        ->{3}->toBe(['Approved to Settled', 0.5]);
});

it('excludes old applications from approved-to-settled deals', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    // Settled recently - counted in both approved and won.
    $settledAfterApproved = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $settledAfterApproved->update(['status' => ApplicationStatus::approved()]);
    $settledAfterApproved->update(['status' => ApplicationStatus::closedWon()]);

    // Went through approved but was closed more than 90 days ago - excluded from approved count.
    $lostAfterApproved = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $lostAfterApproved->update(['status' => ApplicationStatus::approved()]);
    Date::setTestNow('2021-01-01');
    $lostAfterApproved->update(['status' => ApplicationStatus::closedLost()]);
    Date::setTestNow('2021-04-02');

    // Closed recently without reaching approved - counted in neither.
    $lostBeforeApproved = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);
    $lostBeforeApproved->update(['status' => ApplicationStatus::closedLost()]);

    expect(app(ConversionRatesReport::class)->__invoke(
        brokerGroup: $user->defaultGroup
    ))
        // The only approved deal was settled - 100%.
        ->{3}->toBe(['Approved to Settled', 1.0]);
});

it('filters results by broker', function () {
    $user1 = User::factory()
        ->newcrm()
        ->create();

    $user2 = User::factory()
        ->create([
            'default_group_id' => $user1->default_group_id,
        ]);

    // User1's deals.
    $settledByUser1 = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user1->defaultGroup->id,
            'owner_user_id' => $user1->id,
        ]);
    $settledByUser1->update(['status' => ApplicationStatus::closedWon()]);

    $lostByUser1 = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user1->defaultGroup->id,
            'owner_user_id' => $user1->id,
        ]);
    $lostByUser1->update(['status' => ApplicationStatus::closedLost()]);

    // User2's deals.
    $settledByUser2 = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user2->defaultGroup->id,
            'owner_user_id' => $user2->id,
        ]);
    $settledByUser2->update(['status' => ApplicationStatus::closedWon()]);

    expect(app(ConversionRatesReport::class)->__invoke(
        brokerGroup: $user1->defaultGroup,
        brokers: collect([$user1]),
    ))
        // Only user1's deals: 1 settled of 2 total - 50%.
        ->{0}->toBe(['New to Settled', 0.5]);
});

it('excludes applications from other groups', function () {
    $user1 = User::factory()
        ->newcrm()
        ->create();

    $user2 = User::factory()
        ->newcrm()
        ->create();

    // User1's deals in group1.
    $settledInGroup1 = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user1->defaultGroup->id,
            'owner_user_id' => $user1->id,
        ]);
    $settledInGroup1->update(['status' => ApplicationStatus::closedWon()]);

    $lostInGroup1 = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user1->defaultGroup->id,
            'owner_user_id' => $user1->id,
        ]);
    $lostInGroup1->update(['status' => ApplicationStatus::closedLost()]);

    // User2's deals in group2 - should not affect group1's report.
    $settledInGroup2 = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $user2->defaultGroup->id,
            'owner_user_id' => $user2->id,
        ]);
    $settledInGroup2->update(['status' => ApplicationStatus::closedWon()]);

    expect(app(ConversionRatesReport::class)->__invoke(
        brokerGroup: $user1->defaultGroup,
    ))
        // Only group1's deals: 1 settled of 2 total - 50%.
        ->{0}->toBe(['New to Settled', 0.5]);
});

it('filters results by broker when used with introducer groups', function () {
    $brokerUser = User::factory()
        ->newcrm()
        ->create();

    $brokerGroup = $brokerUser->defaultGroup;
    $otherBrokerUser = User::factory()->create(['default_group_id' => $brokerGroup->id]);

    $introducerGroup = Group::factory()->create();
    $introducerUser = User::factory()->create(['default_group_id' => $introducerGroup->id]);

    // brokerUser's settled deal via introducer.
    $settledByBroker = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_by_id' => $introducerUser->id,
        ]);
    $settledByBroker->update(['status' => ApplicationStatus::closedWon()]);

    // otherBrokerUser's lost deal via same introducer — should be excluded.
    $lostByOther = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $otherBrokerUser->id,
            'referred_by_id' => $introducerUser->id,
        ]);
    $lostByOther->update(['status' => ApplicationStatus::closedLost()]);

    expect(app(ConversionRatesReport::class)->__invoke(
        brokerGroup: $brokerGroup,
        brokers: collect([$brokerUser]),
        introducerGroups: collect([$introducerGroup]),
    ))
        // Only brokerUser's 1 deal: 1 settled of 1 — 100%.
        ->{0}->toBe(['New to Settled', 1.0]);
});

it('filters results by introducer group', function () {
    $brokerUser = User::factory()
        ->newcrm()
        ->create();

    $brokerGroup = $brokerUser->defaultGroup;

    $introducerGroup = Group::factory()->create();
    $introducerUser = User::factory()->create(['default_group_id' => $introducerGroup->id]);

    $otherIntroducerGroup = Group::factory()->create();
    $otherIntroducerUser = User::factory()->create(['default_group_id' => $otherIntroducerGroup->id]);

    // From the target introducer group: 1 settled, 1 lost — 50%.
    $settled = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_by_id' => $introducerUser->id,
        ]);

    $settled->update(['status' => ApplicationStatus::closedWon()]);

    $lost = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_by_id' => $introducerUser->id,
        ]);

    $lost->update(['status' => ApplicationStatus::closedLost()]);

    // From a different introducer group — should be excluded.
    $excludedSettled = Application::factory()
        ->consumerIndividual()
        ->create([
            'group_id' => $brokerGroup->id,
            'owner_user_id' => $brokerUser->id,
            'referred_by_id' => $otherIntroducerUser->id,
        ]);

    $excludedSettled->update(['status' => ApplicationStatus::closedWon()]);

    expect(app(ConversionRatesReport::class)->__invoke(
        brokerGroup: $brokerGroup,
        introducerGroups: collect([$introducerGroup]),
    ))
        // 1 settled of 2 from the target introducer group — 50%.
        ->{0}->toBe(['New to Settled', 0.5]);
});

it('returns zero ratios when there are no deals', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    expect(app(ConversionRatesReport::class)->__invoke(
        brokerGroup: $user->defaultGroup,
    ))
        ->{0}->toBe(['New to Settled', 0.0])
        ->{1}->toBe(['New to Review', 0.0])
        ->{2}->toBe(['Review to Submitted', 0.0])
        ->{3}->toBe(['Approved to Settled', 0.0]);
});
