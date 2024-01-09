<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant;
use App\Models\Application\Address;
use App\Models\Application\Income;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values\IncomeSituation;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('omits previous international occupancy history', function () {
    ($applicant = $this->traveler->getApplication()->primaryApplicant())->occupancies()->save(
        Occupancy::factory()->previous()->create([
            'address_id' => Address::factory()->newZealand(),
        ])
    );

    tap(Applicant::fromModel($applicant), function (Applicant $applicant) {
        expect($applicant->addresses)->toHaveCount(2);
        expect(collect($applicant->addresses)->where('state', 'Auckland')->isEmpty())->toBeTrue();
    });
});

it('omits centrelink secondary income in employment', function () {
    ($applicant = $this->traveler->getApplication()->primaryApplicant())->incomes()->save(
        Income::factory()->centrelink()->make([
            'income_situation' => (string) IncomeSituation::secondary(),
            'net_monthly_amount' => null,
            'benefit_amount' => 1234.0,
            'income_period' => 'Monthly',
            'start_date' => '2016-08-01',
            'end_date' => null,
            'employer_name' => 'Temporary Employer Name',
            'business_name' => null,
            'employment_contact_phone' => null,
            'contact_person_direct_mobile' => null,
            'employment_job_status' => null,
            'gross_annual_income' => null,
        ])
    )->application()->associate($this->traveler->getApplication());

    expect(Applicant::fromModel($applicant)->employments)->toHaveCount(2);
});
