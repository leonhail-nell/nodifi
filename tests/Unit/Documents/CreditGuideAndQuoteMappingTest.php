<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Documents\Actions\CreditGuideAndQuote;
use App\Models\Application\Application;
use App\User;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\MocksForrest;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksForrest::class,
)->group('Slow');

beforeEach(function () {
    Date::setTestNow('2024-01-10');
});

it('maps a partner that is a credit representative', function () {
    $this->mockPartnerLookup('partner_credit_rep', 'PLAN.070543', 'a4F9p00000b7kqQEAQ', 'a489p0000006G8XAAU');

    $user = User::factory()->create(['username' => 'PLAN.070543']);
    $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

    $creditGuideAndQuote = (new CreditGuideAndQuote())($application->primaryApplicant())->data();

    unset($creditGuideAndQuote['logoPath']);

    expect($creditGuideAndQuote)->toMatchSnapshot();
});

it('maps an introducer that is a credit rep of a licensee', function () {
    $this->mockPartnerLookup('introducer_credit_rep_of_licensee', 'PLAN.070541', 'a4F9p00000b7fh8EAA', 'a489p0000006FyrAAE');

    $user = User::factory()->create(['username' => 'PLAN.070541']);
    $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

    $creditGuideAndQuote = (new CreditGuideAndQuote())($application->primaryApplicant())->data();

    unset($creditGuideAndQuote['logoPath']);

    expect($creditGuideAndQuote)->toMatchSnapshot();
});

it('maps an introducer that is an employee of a credit licensee', function () {
    $this->mockPartnerLookup('introducer_employee_of_licensee', 'PLAN.070545', 'a4F9p00000b7k4DEAQ', 'a489p0000006FyrAAE');

    $user = User::factory()->create(['username' => 'PLAN.070545']);
    $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

    $creditGuideAndQuote = (new CreditGuideAndQuote())($application->primaryApplicant())->data();

    unset($creditGuideAndQuote['logoPath']);

    expect($creditGuideAndQuote)->toMatchSnapshot();
});
