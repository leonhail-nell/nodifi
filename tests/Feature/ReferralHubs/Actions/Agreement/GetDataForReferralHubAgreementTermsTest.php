<?php

declare(strict_types=1);

use App\Enums\CreditLicenseSource;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubFee;
use App\MyCRM\Requests\GetCreditLicenseRequest;
use App\ReferralHubs\Actions\Agreement\GetDataForReferralHubAgreementTerms;
use App\User;
use Illuminate\Validation\ValidationException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\Fakes\Fixtures\ClientCredentialsTokenFixture;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->hub = ReferralHub::factory()
        ->has(ReferralHubFee::factory()->novatedLease()->percentage()->withPercentageFees(), 'fees')
        ->for(Group::factory()->withReferralAgreementExecutor(['mycrm_id' => '123456'])->withBrokerDetails()->create([
            'email' => 'hub@example.com',
        ]))
        ->open()
        ->create();

    $this->referrer = tap(Group::factory()->withBrokerDetails()->create(['email' => 'referrer@example.com']), function (Group $group) {
        $group->users()->saveMany([
            User::factory()->referralAgreementExecutor()->create([
                'default_group_id' => $group->id,
            ]),
        ]);
    });
});

describe(GetDataForReferralHubAgreementTerms::class, function () {
    it('throws when no primary broker for the referral hub exists', function () {
        $this->hub->group->users()->delete();

        app(GetDataForReferralHubAgreementTerms::class)->__invoke($this->hub, $this->referrer);
    })->expectException(RuntimeException::class);

    it('will call mycrm for the credit license information', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            GetCreditLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license_afx_agreements'),
        ]);

        // Swallow the Exception because we only care about testing the Saloon connector
        try {
            app(GetDataForReferralHubAgreementTerms::class)->__invoke($this->hub, $this->referrer);
        } catch (Exception) {
        }

        Saloon::assertSent(GetCreditLicenseRequest::class);
    });

    it('will throw if data is missing', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            GetCreditLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license_afx_agreements'),
        ]);

        $this->hub->group->update([
            'email' => null,
        ]);

        app(GetDataForReferralHubAgreementTerms::class)->__invoke($this->hub, $this->referrer);
    })->expectException(ValidationException::class);

    it('will return validated referral hub agreement terms data', function () {
        Date::setTestNow('2024-12-01');

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            GetCreditLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license_afx_agreements'),
        ]);

        expect(app(GetDataForReferralHubAgreementTerms::class)->__invoke($this->hub, $this->referrer))
            ->currentDate->toBe('01/12/2024')
            ->requiresCreditLicenseChecks->toBeTrue()
            ->referralHubEntityName->toBe('Vianca Industrial Group LTD')
            ->referralHubAbn->toBe('15624191082')
            ->referralHubAddress->toBe('Richmond QLD 4000')
            ->referralHubEmailAddress->toBe('hub@example.com')
            ->referralHubState->toBe('Queensland')
            ->isReferralHubCreditLicenseHolder->toBeFalse()
            ->referrerEntityName->toBe('Vianca Industrial Group LTD')
            ->referrerLegalName->toBe('Vianca Industrial Group LTD')
            ->referrerAbn->toBe('15624191082')
            ->referrerAddress->toBe('Richmond QLD 4000')
            ->referrerEmail->toBe('referrer@example.com')
            ->referrerBusiness->toBe('business');
    });

    it('uses the first agreement executors email address as a fallback', function () {
        Date::setTestNow('2024-12-01');

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            GetCreditLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license_afx_agreements'),
        ]);

        $this->referrer->update([
            'email' => null,
        ]);

        $this->referrer->users->first()->update([
            'email' => 'executor@example.com',
        ]);

        expect(app(GetDataForReferralHubAgreementTerms::class)->__invoke($this->hub, $this->referrer))
            ->currentDate->toBe('01/12/2024')
            ->requiresCreditLicenseChecks->toBeTrue()
            ->referralHubEntityName->toBe('Vianca Industrial Group LTD')
            ->referralHubAbn->toBe('15624191082')
            ->referralHubAddress->toBe('Richmond QLD 4000')
            ->referralHubEmailAddress->toBe('hub@example.com')
            ->referralHubState->toBe('Queensland')
            ->isReferralHubCreditLicenseHolder->toBeFalse()
            ->referrerEntityName->toBe('Vianca Industrial Group LTD')
            ->referrerLegalName->toBe('Vianca Industrial Group LTD')
            ->referrerAbn->toBe('15624191082')
            ->referrerAddress->toBe('Richmond QLD 4000')
            ->referrerEmail->toBe('executor@example.com')
            ->referrerBusiness->toBe('business');
    });

    it('does not validate the credit rep number if the org holds a credit license', function () {
        Date::setTestNow('2024-12-01');

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            GetCreditLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
        ]);

        expect(app(GetDataForReferralHubAgreementTerms::class)->__invoke($this->hub, $this->referrer))
            ->currentDate->toBe('01/12/2024')
            ->requiresCreditLicenseChecks->toBeTrue()
            ->referralHubEntityName->toBe('Vianca Industrial Group LTD')
            ->referralHubAbn->toBe('15624191082')
            ->referralHubAddress->toBe('Richmond QLD 4000')
            ->referralHubEmailAddress->toBe('hub@example.com')
            ->referralHubState->toBe('Queensland')
            ->isReferralHubCreditLicenseHolder->toBeTrue()
            ->referrerEntityName->toBe('Vianca Industrial Group LTD')
            ->referrerLegalName->toBe('Vianca Industrial Group LTD')
            ->referrerAbn->toBe('15624191082')
            ->referrerAddress->toBe('Richmond QLD 4000')
            ->referrerEmail->toBe('referrer@example.com')
            ->referrerBusiness->toBe('business');
    });

    it('does not require credit license validation if the hub does not require a credit license', function () {
        Date::setTestNow('2024-12-01');

        $this->hub->group->update([
            'credit_license_source' => CreditLicenseSource::Other->value,
        ]);

        expect(app(GetDataForReferralHubAgreementTerms::class)->__invoke($this->hub, $this->referrer))
            ->currentDate->toBe('01/12/2024')
            ->requiresCreditLicenseChecks->toBeFalse()
            ->referralHubEntityName->toBe('Vianca Industrial Group LTD')
            ->referralHubAbn->toBe('15624191082')
            ->referralHubAddress->toBe('Richmond QLD 4000')
            ->referralHubEmailAddress->toBe('hub@example.com')
            ->referralHubState->toBe('Queensland')
            ->isReferralHubCreditLicenseHolder->toBeNull()
            ->referrerEntityName->toBe('Vianca Industrial Group LTD')
            ->referrerLegalName->toBe('Vianca Industrial Group LTD')
            ->referrerAbn->toBe('15624191082')
            ->referrerAddress->toBe('Richmond QLD 4000')
            ->referrerEmail->toBe('referrer@example.com')
            ->referrerBusiness->toBe('business');

        Saloon::assertNothingSent();
    });
});
