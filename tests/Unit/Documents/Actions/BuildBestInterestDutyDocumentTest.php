<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Documents\Actions\BuildBestInterestDutyDocument;
use App\Enums\AuState;
use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\Models\Application\Expense;
use App\Models\Application\Group;
use App\Models\Application\LivingExpense;
use App\Models\Application\Person;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use App\Nodifi\Enum\Values\Frequency;
use App\User;
use Illuminate\Support\Facades\Date;
use RuntimeException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\MyCrmFixture;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('MyCRM');

beforeEach(function () {
    Date::setTestNow('2024-01-10');
});

describe(BuildBestInterestDutyDocument::class, function () {
    it('throws if bid is missing on the application', function () {
        $application = Application::factory()->create([
            'owner_user_id' => User::factory()->create(),
        ]);

        app(BuildBestInterestDutyDocument::class)->__invoke($application);
    })->throws(
        exception: RuntimeException::class,
        exceptionMessage: 'BID does not exist for application'
    );

    it('gets data from mycrm and generates a bid document', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
        ]);

        $group = Group::factory()->create([
            'name' => 'Some Broker Group',
            'address' => '123 Fake Street',
            'suburb' => 'Adelaide',
            'state' => AuState::SA->value,
            'postcode' => '5000',
            'abn' => '12345678910',
        ]);

        $application = Application::factory()->create([
            'owner_user_id' => User::factory()->create([
                'email' => 'some-credit-rep@nodifi.test',
                'phone' => '0404000000',
                'first_name' => 'Some',
                'last_name' => 'Credit Rep',
                'mycrm_id' => '123456',
                'default_group_id' => $group->id,
            ]),
            'group_id' => $group->id,
        ]);

        $application->people()->saveMany([
            Person::factory()->applicant()->consumerIndividual()->primaryPerson()->create(),
            Person::factory()->applicant()->consumerIndividual()->secondaryPerson()->create(),
        ]);

        $bid = Bid::factory()->create();
        $bid->bidLenders()->createMany([
            BidLender::factory()->make()->toArray(),
            BidLender::factory()->alternative()->make()->toArray(),
        ]);

        $application->bid()->save($bid);

        $bid = app(BuildBestInterestDutyDocument::class)->__invoke($application)->data();

        expect($bid['your_broker'])
            ->{'Client Name'}->toBe('Jane and John')
            ->{'Broker Name'}->toBe('Some Credit Rep')
            ->{'Broker Mobile'}->toBe('0404000000')
            ->and($bid['full_transparency_p1'])
            ->{'Origination Fee'}->toBe('$650.00')
            ->{'Business Name'}->toBe('Entourage Finance Pty Ltd')
            ->and($bid['broker']['account'])
            ->name->toBe('Some Credit Rep')
            ->partner_name->toBe('Some Broker Group')
            ->full_address->toBe('123 Fake Street, Adelaide, South Australia 5000')
            ->credit_auth_details->toBe('Australian Credit License Number: 475676')
            ->abn->toBe('12345678910')
            ->and($bid['broker']['licensee'])
            ->name->toBe('Entourage Finance Pty Ltd')
            ->full_address->toBe('Level 5, 9-11 Cremorne St, Cremorne VIC 3121')
            ->abn->toBe('63605295234')
            ->email->toBe('damien@entourage.com.au')
            ->number->toBe('Australian Credit License Number: 475676')
            ->and($bid['broker'])
            ->creditType->toBe('')
            ->legal_entity_name->toBe('Some Broker Group')
            ->branding_color->toBe('#477C73')
            ->logo_url->toBeNull()
            ->document_name->toBe('Game Plan');
    });

    it('gets logo path from mycrm and generates a bid document', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
        ]);

        $group = Group::factory()->create([
            'name' => 'Some Broker Group',
            'address' => '123 Fake Street, Adelaide SA 5000',
            'abn' => '12345678910',
        ]);

        $group->settings->theme->logoPath = '/some/path/to/logo.png';
        $group->save();

        $application = Application::factory()->create([
            'owner_user_id' => User::factory()->create([
                'email' => 'some-credit-rep@nodifi.test',
                'phone' => '0404000000',
                'first_name' => 'Some',
                'last_name' => 'Credit Rep',
                'mycrm_id' => '123456',
                'default_group_id' => $group->id,
            ]),
            'group_id' => $group->id,
        ]);

        $application->people()->saveMany([
            Person::factory()->applicant()->consumerIndividual()->primaryPerson()->create(),
            Person::factory()->applicant()->consumerIndividual()->secondaryPerson()->create(),
        ]);

        $bid = Bid::factory()->create();
        $bid->bidLenders()->createMany([
            BidLender::factory()->make()->toArray(),
            BidLender::factory()->alternative()->make()->toArray(),
        ]);

        $application->bid()->save($bid);

        $bid = app(BuildBestInterestDutyDocument::class)->__invoke($application)->data();

        expect($bid['broker'])
            ->logo_url->toEndWith('/some/path/to/logo.png')
            ->document_name->toBe('Game Plan');
    });

    it('formats selected product information correctly', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
        ]);

        $group = Group::factory()->create([
            'name' => 'Some Broker Group',
            'address' => '123 Fake Street, Adelaide SA 5000',
            'abn' => '12345678910',
        ]);

        $group->settings->theme->logoPath = '/some/path/to/logo.png';
        $group->save();

        $application = Application::factory()->create([
            'owner_user_id' => User::factory()->create([
                'email' => 'some-credit-rep@nodifi.test',
                'phone' => '0404000000',
                'first_name' => 'Some',
                'last_name' => 'Credit Rep',
                'mycrm_id' => '123456',
                'default_group_id' => $group->id,
            ]),
            'group_id' => $group->id,
        ]);

        $application->people()->saveMany([
            Person::factory()->applicant()->consumerIndividual()->primaryPerson()->create(),
            Person::factory()->applicant()->consumerIndividual()->secondaryPerson()->create(),
        ]);

        $bid = Bid::factory()->create([
            'alternative_summary' => 'some alternative summary',
        ]);

        $bid->bidLenders()->saveMany([
            BidLender::factory()->plenti()->create([
                'loan_term' => '60',
                'payment_frequency' => Frequency::fortnightly()->value,
                'customer_rate' => '7.00',
                'loan_term_months' => 28,
                'monthly_payment' => '2503.00',
                'regular_repayment' => 1146.00,
            ]),

            BidLender::factory()->macquarie()->alternative()->create([
                'loan_term' => '24',
                'payment_frequency' => Frequency::monthly()->value,
                'customer_rate' => '9.50',
                'loan_term_months' => 24,
                'monthly_payment' => '300.00',
                'regular_repayment' => 300.00,
            ]),
        ]);

        $application->bid()->save($bid);

        $bid = app(BuildBestInterestDutyDocument::class)->__invoke($application)->data();

        expect($bid['selected_product'])
            ->{'Lender Name'}->toBe('Plenti')
            ->{'Lender Class'}->toBe('lender-logo-plenti')
            ->{'Loan Term'}->toBe('60 Fortnights (28 Months)')
            ->{'Estimated Interest Rate'}->toBe('7.00%')
            ->{'Required Loan Amount'}->toBe('$30,000.00')
            ->{'Estimated Repayment'}->toBe('$1,146.00 per fortnight')
            ->{'Monthly Repayment'}->toBe('$2,503.00')
            ->and($bid['alternative'])
            ->{'Lender Name'}->toBe('Macquarie')
            ->{'Lender Class'}->toBe('lender-logo-macquarie')
            ->{'Loan Term'}->toBe('24 Months')
            ->{'Estimated Interest Rate'}->toBe('9.50%')
            ->{'Required Loan Amount'}->toBe('$30,000.00')
            ->{'Estimated Repayment'}->toBe('$300.00 per month')
            ->{'Monthly Repayment'}->toBe('$300.00')
            ->{'Alternative Summary'}->toBe('some alternative summary');
    });
});
