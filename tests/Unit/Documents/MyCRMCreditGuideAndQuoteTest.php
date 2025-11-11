<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\MyCRMCreditGuideAndQuote;
use App\Models\Application\Group;
use App\MyCRM\Data\Brokers\BrokerInfoData;
use App\MyCRM\Data\Brokers\BrokerLicenseData;
use App\MyCRM\Data\Brokers\LenderListData;
use App\MyCRM\Data\Brokers\LicenseeInfoData;
use App\MyCRM\Data\Brokers\TopLenderData;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('does not throw if the broker has their own credit license', function () {
    $creditRepGroup = Group::factory()
        ->withBrokerDetails()
        ->create();

    $creditRep = tap(User::factory()->create(), function (User $user) use ($creditRepGroup) {
        $user->groups()->attach($creditRepGroup);
        $user->defaultGroup()->associate($creditRepGroup);
    });

    expect(fn () => new MyCRMCreditGuideAndQuote(
        applicantName: 'Some Client',
        creditRep: $creditRepGroup,
        loanWriter: $creditRep,
        creditLicense: new BrokerLicenseData(
            creditLicenseNumber: '',
            name: '',
            companyNumber: '',
            businessNumber: '',
            email: '',
            phone: '',
            address: '',
            idrComplaintsOfficer: '',
            idrAddress: '',
            idrEmail: '',
            idrPhone: '',
            creditRepresentativeNumber : '',
            isBrokerCreditRepresentative: false
        ),
        topLenders: new TopLenderData(
            brokerInfo: new BrokerInfoData(
                topLenderList: [
                    new LenderListData(name: 'Pepper', percentage: 20),
                    new LenderListData(name: 'CBA', percentage: 20),
                    new LenderListData(name: 'NAB', percentage: 20),
                    new LenderListData(name: 'ANZ', percentage: 20),
                    new LenderListData(name: 'ING', percentage: 20),
                    new LenderListData(name: 'Bluestrong', percentage: 20),
                ],
                lastYearLenderCount: 6,
                brokerFullName: 'Bobs Jones'
            ), licenseeInfo: new LicenseeInfoData(
                topLenderList: [
                    new LenderListData(name: 'Pepper', percentage: 20),
                    new LenderListData(name: 'CBA', percentage: 20),
                    new LenderListData(name: 'NAB', percentage: 20),
                    new LenderListData(name: 'ANZ', percentage: 20),
                    new LenderListData(name: 'ING', percentage: 20),
                    new LenderListData(name: 'Bluestrong', percentage: 20),
                ],
            )
        )
    ))
        ->not
        ->toThrow(DocumentGenerationFailed::class, 'missing top 6 lenders');
});
