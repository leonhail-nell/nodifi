<?php

declare(strict_types=1);

use App\MyCRM\Data\Brokers\BrokerInfoData;
use App\MyCRM\Data\Brokers\BrokerLicenseData;
use App\MyCRM\Data\Brokers\LenderListData;
use App\MyCRM\Data\Brokers\LicenseeInfoData;
use App\MyCRM\Data\Brokers\OrganisiationServicePlanData;
use App\MyCRM\Data\Brokers\ServicePlanData;
use App\MyCRM\Data\Brokers\TopLenderData;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use App\MyCRM\Requests\Brokers\GetBrokerServicePlanDetailsRequest;
use App\MyCRM\Requests\Brokers\GetBrokerTopLendersRequest;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\MyCrmFixture;
use Tests\TestCase;

uses(TestCase::class)->group('MyCRM');

describe('Broker resource', function () {
    it('can fetch the credit license for a broker', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/brokers/credit-license-auth'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/brokers/get-broker-credit-license-response'),
        ], userId: 1003296);

        expect($client->brokers()->license(2435409))
            ->toBeInstanceOf(BrokerLicenseData::class)
            ->creditLicenseNumber->toBe('475676')
            ->name->toBe('Entourage Finance Pty Ltd')
            ->companyNumber->toBe('605295234')
            ->businessNumber->toBe('63605295234')
            ->email->toBe('damien@entourage.com.au')
            ->phone->toBe('394211651')
            ->address->toBe('Level 5, 9-11 Cremorne St, Cremorne VIC 3121')
            ->idrComplaintsOfficer->toBe('LM Broker Services Complaints')
            ->idrAddress->toBe('GPO Box 5200, Sydney NSW 2001')
            ->idrEmail->toBe('resolutions@loanmarketgroup.com')
            ->idrPhone->toBe('1800 763 486 (free call)')
            ->creditRepresentativeNumber->toBe('')
            ->isBrokerCreditRepresentative->toBeFalse()
            ->orgCreditRepresentativeNumber->toBe('')
            ->isOrgCreditRepresentative->toBeFalse();
    });

    it('can fetch top lenders for a broker', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/brokers/top-lenders-auth'),
            GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/brokers/top-lenders-response'),
        ], userId: 1003296);

        expect($client->brokers()->topLenders(2435409))
            ->toBeInstanceOf(TopLenderData::class)
            ->brokerInfo->toBeInstanceOf(BrokerInfoData::class)
            ->brokerInfo->lastYearLenderCount->toBe(13)
            ->brokerInfo->brokerFullName->toBe('Damien RXXXXXXe')
            ->brokerInfo->topLenderList->toHaveCount(6)
            ->brokerInfo->topLenderList->toContainOnlyInstancesOf(LenderListData::class)
            ->brokerInfo->topLenderList->{0}->name->toBe('Commonwealth Bank')
            ->brokerInfo->topLenderList->{0}->percentage->toBe(17.39)
            ->licenseeInfo->toBeInstanceOf(LicenseeInfoData::class)
            ->licenseeInfo->topLenderList->toHaveCount(6)
            ->licenseeInfo->topLenderList->toContainOnlyInstancesOf(LenderListData::class)
            ->licenseeInfo->topLenderList->{0}->name->toBe('Bank of Melbourne')
            ->licenseeInfo->topLenderList->{0}->percentage->toBe(20.49);
    });

    it('can fetch bulk service plan details for a broker', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/brokers/service-plan-auth'),
            GetBrokerServicePlanDetailsRequest::class => MockResponse::fixture('mycrm/nodifi/brokers/service-plan-response'),
        ], userId: 1003296);

        expect($client->brokers()->servicePlan(6212))
            ->toBeInstanceOf(ServicePlanData::class)
            ->organisations->toHaveCount(1)
            ->organisations->toContainOnlyInstancesOf(OrganisiationServicePlanData::class)
            ->organisations->{0}->organisationId->toBe(6212)
            ->organisations->{0}->planName->toBe('Partner')
            ->organisations->{0}->internalCode->toBe('PTNR.001');
    });
});
