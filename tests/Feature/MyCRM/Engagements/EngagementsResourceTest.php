<?php

declare(strict_types=1);

use App\MyCRM\Data\Contacts\ContactGroupData;
use App\MyCRM\Data\Contacts\CreatedClientData;
use App\MyCRM\Data\Contacts\Entities\CreateEntityData;
use App\MyCRM\Data\Contacts\People\CreatePersonData;
use App\MyCRM\Data\Engagements as Data;
use App\MyCRM\Data\Engagements\CreateEngagementWithEntityData;
use App\MyCRM\Data\Engagements\CreateEngagementWithPersonData;
use App\MyCRM\Data\Engagements\EngagementWithEntityCreatedData;
use App\MyCRM\Data\Engagements\EngagementWithPersonCreatedData;
use App\MyCRM\Enums\DealStatus;
use App\MyCRM\Enums\PartyType;
use App\MyCRM\Requests\Engagements as Requests;
use App\MyCRM\Requests\Engagements\CreateEngagementWithEntityRequest;
use App\MyCRM\Requests\Engagements\CreateEngagementWithPersonRequest;
use Carbon\CarbonImmutable;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\MyCrmFixture;
use Tests\TestCase;

uses(TestCase::class)->group('MyCRM');

describe('Engagements resource', function () {
    it('can update details for a commercial deal', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/engagements/update-commercial-deal-auth'),
            Requests\UpdateCommercialDealDetailsRequest::class => MockResponse::fixture('mycrm/nodifi/engagements/update-commercial-deal-response'),
        ], userId: 2435409);

        expect($client->engagements()->updateCommercialDeal(19800, new Data\CommercialDealDetailsData(
            submittedDate: CarbonImmutable::parse('2025-02-14'),
            decisionDate: CarbonImmutable::parse('2025-02-16'),
            settlementDate: CarbonImmutable::parse('2025-02-17'),
            status: DealStatus::Review,
        )))->toBeTrue();
    });

    it('can create an engagement with a person contact', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/engagements/create-with-person-contact-auth'),
            CreateEngagementWithPersonRequest::class => MockResponse::fixture('mycrm/nodifi/engagements/create-with-person-contact-response'),
        ], userId: 1128015);

        expect($client->engagements()->createWithPerson(new CreateEngagementWithPersonData(
            title: 'The Test Entity',
            applicationId: 983602748710109184,
            applicationGuid: 'e586b11e-0b5d-4f66-8987-72d8c54a66ae',
            people: [
                new CreatePersonData(
                    email: 'test.test@loanmarketgroup.com',
                    firstName: 'Test',
                    middleName: 'Emerson',
                    lastName: 'Test',
                    mobilePhone: '+61455555555',
                    preferredName: 'Testy Test',
                    dateOfBirth: new DateTime('1970-01-01'),
                    title: 'Mr',
                    consentMarketing: true,
                    electronicMessaging: true,
                    privacyActSigned: true,
                    thirdPartyDisclosure: true,
                ),
            ],
        )))
            ->toBeInstanceOf(EngagementWithPersonCreatedData::class)
            ->engagementId->toBe(19833)
            ->contact->toBeInstanceOf(ContactGroupData::class)
            ->contact->familyId->toBe(8545937)
            ->contact->people->toHaveCount(1)
            ->contact->people->{0}->toBeInstanceOf(CreatedClientData::class)
            ->contact->people->{0}->id->toBe(10678972);
    });

    it('can create an engagement with an entity contact', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/engagements/create-with-business-contact-auth'),
            CreateEngagementWithEntityRequest::class => MockResponse::fixture('mycrm/nodifi/engagements/create-with-business-contact-response'),
        ], userId: 1128015);

        expect($client->engagements()->createWithEntity(new CreateEngagementWithEntityData(
            title: 'The Test Company',
            applicationId: 983978110574940160,
            applicationGuid: '53325d2b-945d-4dd7-9a91-c12ec0a3c385',
            entity: new CreateEntityData(
                name: 'Acme, Inc.',
                type: PartyType::Company,
            )
        )))
            ->toBeInstanceOf(EngagementWithEntityCreatedData::class)
            ->engagementId->toBe(19834)
            ->familyId->toBe(8545939)
            ->familyAssociatedEntityId->toBe(398805);
    });
});
