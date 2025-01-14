<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\MyCRM\Requests\GetCreditLicenseRequest;
use App\ReferralHubs\Actions\Agreement\GetDataForReferralHubAgreementTerms;
use Illuminate\Validation\ValidationException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\Fakes\Fixtures\ClientCredentialsTokenFixture;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(GetDataForReferralHubAgreementTerms::class, function () {
    it('throws when no primary broker for the referral hub exists', function () {
        $broker = Group::factory()->create();
        $referrer = Group::factory()->create();

        app(GetDataForReferralHubAgreementTerms::class)->__invoke($broker, $referrer);
    })->expectException(RuntimeException::class);

    it('will call mycrm for the credit license information', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            GetCreditLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license_afx_agreements'),
        ]);

        $broker = tap(Group::factory()->withReferralAgreementExecutor(['mycrm_id' => '123456'])->create(), function (Group $group) {
            $group->users->first()->defaultGroup()->associate($group);
        });

        $referrer = Group::factory()->create();

        // Swallow the Exception because we only care about testing the Saloon connector
        try {
            app(GetDataForReferralHubAgreementTerms::class)->__invoke($broker, $referrer);
        } catch (Exception) {
        }

        Saloon::assertSent(GetCreditLicenseRequest::class);
    });

    it('will throw if data is missing', function () {
        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            GetCreditLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license_afx_agreements'),
        ]);

        $broker = tap(Group::factory()->withReferralAgreementExecutor(['mycrm_id' => '123456'])->create(), function (Group $group) {
            $group->users->first()->defaultGroup()->associate($group);
        });

        $referrer = Group::factory()->create();

        app(GetDataForReferralHubAgreementTerms::class)->__invoke($broker, $referrer);
    })->expectException(ValidationException::class);

    it('will return validated referral hub agreement terms data', function () {
        Date::setTestNow('2024-12-01');

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            GetCreditLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license_afx_agreements'),
        ]);

        $broker = tap(
            Group::factory()
                ->withReferralAgreementExecutor(['mycrm_id' => '123456'])
                ->withBrokerDetails()
                ->create([
                    'email' => 'hub@example.com',
                ]),
            function (Group $group) {
                $group->users->first()->defaultGroup()->associate($group);
            },
        );

        $referrer = Group::factory()
            ->withBrokerDetails()
            ->create([
                'email' => 'referrer@example.com',
            ]);

        expect(app(GetDataForReferralHubAgreementTerms::class)->__invoke($broker, $referrer))
            ->currentDate->toBe('01/12/2024')
            ->referralHubEntityName->toBe('Vianca Industrial Group LTD')
            ->referralHubAbn->toBe('15624191082')
            ->referralHubAddress->toBe('Richmond QLD 4000')
            ->referralHubEmailAddress->toBe('hub@example.com')
            ->referralHubState->toBe('Queensland')
            ->isReferralHubCreditLicenseHolder->toBeFalse()
            ->referralHubCreditRepNumber->toBe('123456')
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

        $broker = tap(
            Group::factory()
                ->withReferralAgreementExecutor(['mycrm_id' => '123456'])
                ->withBrokerDetails()
                ->create([
                    'email' => 'hub@example.com',
                ]),
            function (Group $group) {
                $group->users->first()->defaultGroup()->associate($group);
            },
        );

        $referrer = Group::factory()
            ->withReferralAgreementExecutor([
                'email' => 'executor@example.com',
            ])
            ->withBrokerDetails()
            ->create([
                'email' => null,
            ]);

        expect(app(GetDataForReferralHubAgreementTerms::class)->__invoke($broker, $referrer))
            ->currentDate->toBe('01/12/2024')
            ->referralHubEntityName->toBe('Vianca Industrial Group LTD')
            ->referralHubAbn->toBe('15624191082')
            ->referralHubAddress->toBe('Richmond QLD 4000')
            ->referralHubEmailAddress->toBe('hub@example.com')
            ->referralHubState->toBe('Queensland')
            ->isReferralHubCreditLicenseHolder->toBeFalse()
            ->referralHubCreditRepNumber->toBe('123456')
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

        $broker = tap(
            Group::factory()
                ->withReferralAgreementExecutor(['mycrm_id' => '123456'])
                ->withBrokerDetails()
                ->create([
                    'email' => 'hub@example.com',
                ]),
            function (Group $group) {
                $group->users->first()->defaultGroup()->associate($group);
            },
        );

        $referrer = Group::factory()
            ->withReferralAgreementExecutor()
            ->withBrokerDetails()
            ->create([
                'email' => 'referrer@example.com',
            ]);

        expect(app(GetDataForReferralHubAgreementTerms::class)->__invoke($broker, $referrer))
            ->currentDate->toBe('01/12/2024')
            ->referralHubEntityName->toBe('Vianca Industrial Group LTD')
            ->referralHubAbn->toBe('15624191082')
            ->referralHubAddress->toBe('Richmond QLD 4000')
            ->referralHubEmailAddress->toBe('hub@example.com')
            ->referralHubState->toBe('Queensland')
            ->isReferralHubCreditLicenseHolder->toBeTrue()
            ->referralHubCreditRepNumber->toBeEmpty()
            ->referrerEntityName->toBe('Vianca Industrial Group LTD')
            ->referrerLegalName->toBe('Vianca Industrial Group LTD')
            ->referrerAbn->toBe('15624191082')
            ->referrerAddress->toBe('Richmond QLD 4000')
            ->referrerEmail->toBe('referrer@example.com')
            ->referrerBusiness->toBe('business');
    });
});
