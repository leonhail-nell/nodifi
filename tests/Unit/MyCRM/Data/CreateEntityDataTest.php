<?php

declare(strict_types=1);

use App\MyCRM\Data\Contacts\Entities\CreateEntityData;
use App\MyCRM\Enums\EntityType;
use App\Salesforce\Data\AccountData;

uses()->group('MyCRM', 'Salesforce');

describe(CreateEntityData::class, function () {
    it('can create a contact object with an adviser id', function () {
        $entity = new CreateEntityData(
            type: EntityType::Company,
            businessNumber: null,
            companyNumber: null,
            name: 'Testing Company',
            companyName: 'Widget Testing Pty Limited',
            industryCode: null,
            email: 'testing.company@nodifi.test',
            phoneNumber: null,
            notes: null,
            allocatedAdviserId: 0,
            addresses: [],
        );

        expect($entity->withAdviserId(123456))
            ->type->toBe(EntityType::Company)
            ->businessNumber->toBeNull()
            ->companyNumber->toBeNull()
            ->name->toBe('Testing Company')
            ->companyName->toBe('Widget Testing Pty Limited')
            ->industryCode->toBeNull()
            ->email->toBe('testing.company@nodifi.test')
            ->phoneNumber->toBeNull()
            ->notes->toBeNull()
            ->allocatedAdviserId->toBe(123456)
            ->addresses->toBeEmpty();
    });

    it('maps a salesforce account onto a mycrm entity', function () {
        $account = new AccountData(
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

        expect(CreateEntityData::fromNodifiCrm($account))
            ->type->toBe(EntityType::Company)
            ->businessNumber->toBeNull()
            ->companyNumber->toBeNull()
            ->name->toBe('Testing Company')
            ->companyName->toBe('Widget Testing Pty Limited')
            ->industryCode->toBeNull()
            ->email->toBe('testing.company@nodifi.test')
            ->phoneNumber->toBeNull()
            ->allocatedAdviserId->toBe(0)
            ->addresses->toBeEmpty();
    });
});
