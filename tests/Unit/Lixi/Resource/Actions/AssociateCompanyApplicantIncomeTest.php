<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Lixi\Actions\AssociateCompanyApplicantIncome;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

it('associates company applicant income', function () {
    $traveler = LixiTraveler::make()->setApplication(
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->withLoan()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/engagement-16247-commercial-finance')));

    $traveler->setFamResource(
        'Family_394526',
        /** @var \App\Models\Application\Business $business */
        ($business = $application->businesses()->save(Business::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociateCompanyApplicantIncome::class, $traveler);

    expect($business->incomes()->where([
        'kind_id' => Income::businessIncome()->value,
        'abn' => null,
        'business_name' => 'Nick Enterprises',
        'contact_person_direct_mobile' => null,
        'income_period' => null,
        'reporting_period' => null,
        'start_date' => null,
        'end_date' => null,
        'profit_before_tax_annual' => 20_000.00,
    ])->exists())->toBeTrue();
});
