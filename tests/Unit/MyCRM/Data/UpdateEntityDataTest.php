<?php

declare(strict_types=1);

use App\MyCRM\Data\Contacts\Entities\UpdateEntityData;
use App\Salesforce\Data\AccountData;

uses()->group('MyCRM', 'Salesforce');

describe(UpdateEntityData::class, function () {
    it('maps a salesforce person onto a mycrm entity', function () {
        $contact = new AccountData(
            id: '0019200000jDcahAAC',
            ownerId: null,
            brokerGroupId: null,
            brokerGroupName: null,
            mycrmId: null,
            email: 'testing.company@nodifi.test',
            entityType: 'Company',
            phone: null,
            abn: null,
            acn: null,
            name: 'Testing Company',
            companyName: 'Widget Testing Pty Limited',
        );

        expect(UpdateEntityData::fromNodifiCrm($contact))
            ->businessNumber->toBeNull()
            ->companyNumber->toBeNull()
            ->name->toBe('Testing Company')
            ->companyName->toBe('Widget Testing Pty Limited')
            ->industryCode->toBeNull()
            ->email->toBe('testing.company@nodifi.test')
            ->phoneNumber->toBeNull()
            ->addresses->toBeEmpty();
    });
});
