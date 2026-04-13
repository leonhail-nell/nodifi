<?php

declare(strict_types=1);

use App\Crm\Enums\IntroducerAgreementType;
use App\Salesforce\Actions\GetIntroducerContactsForAccountAction;
use App\Salesforce\Data\ContactData;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

describe(GetIntroducerContactsForAccountAction::class, function () {
    it('returns introducer contacts for an account', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account_contact_relation/auth'),
            ExecuteQuery::class => MockResponse::fixture('salesforce/account_contact_relation/query_introducer_contacts'),
        ]);

        $contacts = app(GetIntroducerContactsForAccountAction::class)->__invoke('0019200000jDcahAAC');

        expect($contacts)
            ->toHaveCount(2)
            ->toContainOnlyInstancesOf(ContactData::class);

        expect($contacts[0])
            ->id->toBe('0039200000lVvn4AAC')
            ->firstName->toBe('John')
            ->lastName->toBe('Smith')
            ->email->toBe('john.smith@example.test')
            ->mobilePhone->toBe('0412345678')
            ->nodifiId->toBeNull()
            ->introducer->not->toBeNull();

        expect($contacts[0]->introducer)
            ->agreementType->toBe(IntroducerAgreementType::None)
            ->category->toBeNull()
            ->primaryEmail->toBe('accounts@example.test')
            ->secondaryEmail->toBeNull()
            ->bankAccountName->toBe('John Smith Trust')
            ->bankAccountBsb->toBe('062-000')
            ->bankAccountNumber->toBe('12345678');

        expect($contacts[1])
            ->id->toBe('0039200000lVvn5BBD')
            ->firstName->toBe('Jane')
            ->lastName->toBe('Doe')
            ->introducer->not->toBeNull()
            ->nodifiId->toBe('999');

        expect($contacts[1]->introducer)
            ->primaryEmail->toBe('jane@example.test')
            ->secondaryEmail->toBeNull()
            ->bankAccountName->toBeNull()
            ->bankAccountBsb->toBeNull()
            ->bankAccountNumber->toBeNull();
    });

    it('returns empty array when no introducer contacts exist', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account_contact_relation/auth'),
            ExecuteQuery::class => MockResponse::fixture('salesforce/account_contact_relation/query_empty'),
        ]);

        $contacts = app(GetIntroducerContactsForAccountAction::class)->__invoke('0019200000jDcahAAC');

        expect($contacts)->toBeEmpty();
    });

    it('sends a SOQL query that filters to introducer contacts only', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account_contact_relation/auth'),
            ExecuteQuery::class => MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 200),
        ]);

        app(GetIntroducerContactsForAccountAction::class)->__invoke('0019200000jDcahAAC');

        Saloon::mockClient()->assertSent(
            fn (ExecuteQuery $request) => str_contains(
                $request->query()->get('q'),
                'Contact.IsIntroducer__c = true'
            )
        );
    });
});
