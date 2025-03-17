<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Enums\LenderSlug;
use App\Features\DocumentDataViaMyCRM;
use App\Models\Application\Application;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\MyCRM\Requests\GetCreditLicenseRequest;
use App\MyCRM\Requests\GetTopLendersRequest;
use App\User;
use Illuminate\Support\Facades\Date;
use Laravel\Pennant\Feature;
use RuntimeException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\Fakes\Fixtures\ClientCredentialsTokenFixture;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Date::setTestNow('2024-01-10');
});

it('throws if mycrm_id is missing for the owner of the application', function () {
    Feature::define(DocumentDataViaMyCRM::class, true);

    $application = Application::factory()->create([
        'owner_user_id' => User::factory()->create(),
    ]);

    $application->creditProposalDisclosures()->saveMany([
        CreditProposalDisclosure::factory()->current()->create(),
        CreditProposalDisclosure::factory()->void()->create(),
    ]);

    (new \App\Documents\Actions\CreditProposalDisclosure())($application->creditProposalDisclosure);
})->throws(RuntimeException::class);

it('gets data from mycrm and generates a credit proposal disclosure document', function () {
    Feature::define(DocumentDataViaMyCRM::class, true);

    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
        GetCreditLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
        GetTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
    ]);

    $application = Application::factory()->create([
        'owner_user_id' => User::factory()->withDefaultGroup([
            'name' => 'Nodifi',
        ])->create([
            'email' => 'some-credit-rep@nodifi.test',
            'phone' => '+6906687008',
            'first_name' => 'Some',
            'last_name' => 'Credit Rep',
            'mycrm_id' => '123456',
        ]),
    ]);

    $application->loan()->save(
        Loan::factory()->consumerIndividual()->create([
            'actual_required_loan_amount' => 20000.50,
            'actual_risk_fee' => 245.24,
            'risk_fee_financed' => false,
            'actual_ppsr_fee' => 123.45,
            'ppsr_fee_financed' => false,
            'actual_bank_fees' => 400.25,
            'bank_fees_financed' => false,
            'origination_fee_financed' => false,
            'actual_broker_fee' => 452.2,
            'actual_term_months' => 36,
            'actual_balloon' => 100,
            'actual_monthly_payments' => 191800.41,
            'actual_other_bank_fees' => 340.50,
        ])
    );

    $application->loan->actualLender()->associate(
        Lender::where('slug', LenderSlug::Westpac->value)->first()
    )->save();

    $application->people()->saveMany([
        Person::factory()->applicant()->consumerIndividual()->primaryPerson()->create(),
        Person::factory()->applicant()->consumerIndividual()->secondaryPerson()->create(),
        Person::factory()->applicant()->create(),
    ]);

    $application->creditProposalDisclosures()->saveMany([
        CreditProposalDisclosure::factory()->current()->create(),
        CreditProposalDisclosure::factory()->void()->create(),
    ]);

    $cpdd = (new \App\Documents\Actions\CreditProposalDisclosure())($application->creditProposalDisclosure)->data();

    expect($cpdd)
        ->currentDate->toBe('2024-01-10')
        ->licenseeName->toBe('Entourage Finance Pty Ltd')
        ->licenseeAbn->toBe('63605295234')
        ->licenseeAcl->toBe('475676')
        ->licenseePhone->toBe('394211651')
        ->licenseeAddress->toBe('Level 5, 9-11 Cremorne St, Cremorne VIC 3121')
        ->partnerName->toBe('Nodifi')
        ->partnerCrn->toBe('')
        ->partnerAddressLine1->toBe(null)
        ->partnerAddressLine2->toBe('')
        ->partnerAbn->toBe(null)
        ->partnerPhone->toBe(null)
        ->creditRepName->toBe('Some Credit Rep')
        ->creditRepCrn->toBe('')
        ->creditRepEmail->toBe('some-credit-rep@nodifi.test')
        ->creditRepAbn->toBe(null)
        ->creditRepPhone->toBe('+6906687008')
        ->applicants->{0}->name->toBe('Jane Smith')
        ->applicants->{0}->email->toBe('johnsmith@emailaddress.com')
        ->applicants->{1}->name->toBe('John Smith')
        ->applicants->{1}->email->toBe('johnsmith@emailaddress.com')
        ->financier->toBe('Westpac')
        ->financedAmount->toBe('$20,341.00')
        ->financeTerm->toBe('36 Months')
        ->balloon->toBe('$100.00')
        ->monthlyRepayment->toBe(191800.41)
        ->originationFee->toBe('$452.20')
        ->establishmentFee->toBe('$400.25')
        ->riskFee->toBe('$245.24')
        ->ppsrFee->toBe('$123.45')
        ->otherBankFees->toBe('$340.50')
        ->totalBankFees->toBe('$1,109.44')
        ->creditAvailable->toBe('$20,000.50')
        ->referralPartner->toBe('')
        ->feeEstimate->toBe('$0.00');
});

it('add origination fee on finance amount if origination fee financed', function () {
    Feature::define(DocumentDataViaMyCRM::class, true);

    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
        GetCreditLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
        GetTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
    ]);

    $application = Application::factory()->create([
        'owner_user_id' => User::factory()->withDefaultGroup([
            'name' => 'Nodifi',
        ])->create([
            'email' => 'some-credit-rep@nodifi.test',
            'phone' => '+6906687008',
            'first_name' => 'Some',
            'last_name' => 'Credit Rep',
            'mycrm_id' => '123456',
        ]),
    ]);

    $application->loan()->save(
        Loan::factory()->consumerIndividual()->create([
            'actual_required_loan_amount' => 20000.50,
            'actual_risk_fee' => 245.24,
            'risk_fee_financed' => false,
            'actual_ppsr_fee' => 123.45,
            'ppsr_fee_financed' => false,
            'actual_bank_fees' => 400.25,
            'bank_fees_financed' => false,
            'origination_fee_financed' => true,
            'actual_broker_fee' => 452.2,
            'actual_term_months' => 36,
            'actual_balloon' => 100,
            'actual_monthly_payments' => 191800.41,
            'actual_other_bank_fees' => 340.50,
        ])
    );

    $application->loan->actualLender()->associate(
        Lender::where('slug', LenderSlug::Westpac->value)->first()
    )->save();

    $application->people()->saveMany([
        Person::factory()->applicant()->consumerIndividual()->primaryPerson()->create(),
        Person::factory()->applicant()->consumerIndividual()->secondaryPerson()->create(),
        Person::factory()->applicant()->create(),
    ]);

    $application->creditProposalDisclosures()->saveMany([
        CreditProposalDisclosure::factory()->current()->create(),
        CreditProposalDisclosure::factory()->void()->create(),
    ]);

    $cpdd = (new \App\Documents\Actions\CreditProposalDisclosure())($application->creditProposalDisclosure)->data();

    expect($cpdd)
        ->currentDate->toBe('2024-01-10')
        ->licenseeName->toBe('Entourage Finance Pty Ltd')
        ->licenseeAbn->toBe('63605295234')
        ->licenseeAcl->toBe('475676')
        ->licenseePhone->toBe('394211651')
        ->licenseeAddress->toBe('Level 5, 9-11 Cremorne St, Cremorne VIC 3121')
        ->partnerName->toBe('Nodifi')
        ->partnerCrn->toBe('')
        ->partnerAddressLine1->toBe(null)
        ->partnerAddressLine2->toBe('')
        ->partnerAbn->toBe(null)
        ->partnerPhone->toBe(null)
        ->creditRepName->toBe('Some Credit Rep')
        ->creditRepCrn->toBe('')
        ->creditRepEmail->toBe('some-credit-rep@nodifi.test')
        ->creditRepAbn->toBe(null)
        ->creditRepPhone->toBe('+6906687008')
        ->applicants->{0}->name->toBe('Jane Smith')
        ->applicants->{0}->email->toBe('johnsmith@emailaddress.com')
        ->applicants->{1}->name->toBe('John Smith')
        ->applicants->{1}->email->toBe('johnsmith@emailaddress.com')
        ->financier->toBe('Westpac')
        ->financedAmount->toBe('$20,793.20')
        ->financeTerm->toBe('36 Months')
        ->balloon->toBe('$100.00')
        ->monthlyRepayment->toBe(191800.41)
        ->originationFee->toBe('$452.20')
        ->establishmentFee->toBe('$400.25')
        ->riskFee->toBe('$245.24')
        ->ppsrFee->toBe('$123.45')
        ->otherBankFees->toBe('$340.50')
        ->totalBankFees->toBe('$1,109.44')
        ->creditAvailable->toBe('$20,452.70')
        ->referralPartner->toBe('')
        ->feeEstimate->toBe('$0.00');
});
