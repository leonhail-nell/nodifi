<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Documents\Actions\CreditGuideAndQuote;
use App\Models\Application\Application;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Slow');

it('maps partner that is a credit licensee', function () {
    $user = User::factory()->create(['username' => 'PLAN.070543']);
    $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

    $creditGuideAndQuote = (new CreditGuideAndQuote())($application->primaryApplicant())->data();

    expect($creditGuideAndQuote)->toMatchSnapshot();
});

it('maps an introducer that is a credit rep of a license', function () {
    $user = User::factory()->create(['username' => 'PLAN.070541']);
    $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

    $creditGuideAndQuote = (new CreditGuideAndQuote())($application->primaryApplicant())->data();

    expect($creditGuideAndQuote)->toMatchSnapshot();
});

it('maps an introducer that is an employee of a credit license', function () {
    $user = User::factory()->create(['username' => 'PLAN.070545']);
    $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

    $creditGuideAndQuote = (new CreditGuideAndQuote())($application->primaryApplicant())->data();

    expect($creditGuideAndQuote)->toMatchSnapshot();
});
