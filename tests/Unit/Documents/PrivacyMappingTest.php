<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Documents\Actions\PrivacyForApplicant;
use App\Models\Application\Application;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Slow');

/**
 * These tests interact with SalesForce with "live" (test) data that
 * can be modified at any time during manual testing. As such, we
 * skip running these tests if the SalesForce API is disabled.
 */
beforeEach(function () {
    $this->travelTo('2017-06-15');
})->skip(fn () => config('salesforce.api_disabled'));

it('maps partner that is a credit licensee', function () {
    $application = User::factory()->create(['username' => 'PLAN.070543'])->ownedApplications()->save(
        Application::factory()->consumerIndividual()->create()
    );

    $privacy = (new PrivacyForApplicant())($application->primaryApplicant())->data();

    unset($privacy['logoPath']);

    expect($privacy)->toEqualCanonicalizing([
        'currentDate' => '15-06-2017',
        'partnerAbn' => '9988778899',
        'customerName' => 'Jane Smith',
        'partnerLegalEntityName' => 'Janes Finance Pty Ltd',
        'partnerPhone' => 'N/A',
        'partnerFullAddress' => 'N/A',
    ]);
});

it('maps an introducer that is a credit rep of a license', function () {
    $user = User::factory()->create(['username' => 'PLAN.070541']);
    $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

    $privacy = (new PrivacyForApplicant())($application->primaryApplicant())->data();

    unset($privacy['logoPath']);

    expect($privacy)->toEqualCanonicalizing([
        'currentDate' => '15-06-2017',
        'partnerFullAddress' => '123 Main Street, ADELAIDE SA 5000 Australia',
        'partnerAbn' => '22233445566',
        'partnerLegalEntityName' => 'Bobs Finance House Pty Ltd',
        'customerName' => 'Jane Smith',
        'partnerPhone' => 'N/A',
    ]);
});

it('maps an introducer that is an employee of a credit license', function () {
    $user = User::factory()->create(['username' => 'PLAN.070545']);
    $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

    $privacy = (new PrivacyForApplicant())($application->primaryApplicant())->data();

    unset($privacy['logoPath']);

    expect($privacy)->toEqualCanonicalizing([
        'currentDate' => '15-06-2017',
        'partnerFullAddress' => '123 Main Street, ADELAIDE SA 5000 Australia',
        'partnerAbn' => '22233445566',
        'partnerLegalEntityName' => 'Bobs Finance House Pty Ltd',
        'customerName' => 'Jane Smith',
        'partnerPhone' => 'N/A',
    ]);
});
