<?php

declare(strict_types=1);

use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Enums\Applications\ApplicationFormType;
use App\Http\Controllers\Api\Application\CreateSalesforceApplicationController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\AppLoanType;
use App\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(CreateSalesforceApplicationController::class, function () {
    it('requires authorisation to create an application', function () {
        postJson(route('api.v2.salesforce.applications.store'))->assertUnauthorized();
    });

    it('checks a user is authorised to create an application', function () {
        Passport::actingAs(test()->resolveActor('user'));

        $user = User::factory()->active()->registered()->grouped()->create();

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
        ]))->assertForbidden();
    });

    it('requires a primary applicant for each business application type', function (ApplicationType $type) {
        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => true,
            'opportunityId' => 'abc123def456',
            'applicationType' => $type->value,
            'businesses' => [
                [
                    'isApplicant' => false,
                    'businessLegalName' => 'A non-applicant business',
                    'businessPhoneNumber' => '1800123456',
                ],
            ],
        ]))->assertJsonValidationErrors('applicant');
    })->with([
        'Commercial' => [fn () => ApplicationType::commercialLending()],
        'Company' => [fn () => ApplicationType::commercialCompany()],
        'Partnership' => [fn () => ApplicationType::commercialPartnership()],
        'Trust - Company Trustee' => [fn () => ApplicationType::commercialTrustCompanyTrustee()],
        'Trust - Individual Trustee' => [fn () => ApplicationType::commercialTrustIndividualTrustee()],
    ]);

    it('requires a primary applicant for each individual application type', function (ApplicationType $type) {
        test()->travelTo('2025-02-13');

        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => true,
            'opportunityId' => 'abc123def456',
            'applicationType' => $type->value,
            'people' => [
                [
                    'isApplicant' => false,
                    'firstName' => 'Testy',
                    'lastName' => 'Test',
                    'email' => 'testy.test@nodifi.test',
                    'mobilePhone' => '0400000000',
                ],
            ],
        ]))->assertJsonValidationErrors('applicant');
    })->with([
        'Individual' => [fn () => ApplicationType::consumerIndividual()],
        'Joint' => [fn () => ApplicationType::consumerJoint()],
        'Non-borrowing spouse' => [fn () => ApplicationType::consumerIndividualNonBorrowingSpouse()],
        'PAYG chattel mortgage' => [fn () => ApplicationType::commercialPAYGChattelMortgage()],
        'Sole trader' => [fn () => ApplicationType::commercialSoleTrader()],
    ]);

    it('can create an individual application', function () {
        test()->travelTo('2025-02-13');

        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => false,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::consumerIndividual()->value,
            'people' => [
                [
                    'firstName' => 'Testy',
                    'middleName' => 'van der',
                    'lastName' => 'Test',
                    'dateOfBirth' => '1970-01-01',
                    'email' => 'testy.test@nodifi.test',
                    'mobilePhone' => '0498765432',
                    'isApplicant' => true,
                    'driversLicenceNumber' => '123456789',
                    'driversLicenceCardNumber' => 'AB12345',
                    'driversLicenceState' => 'South Australia',
                    'driversLicenceExpiry' => '2025-12-31',
                    'residentialAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'Testy Test')
                ->where('type', AppLoanType::consumerAsset()->value)
                ->where('applicationType', ApplicationType::consumerIndividual()->value)
                ->where('applicantType', ApplicantType::person()->value)
                ->where('isCommercial', false)
                ->where('applicationFormType', ApplicationFormType::Individual->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect(Application::with('loan', 'addresses', 'occupancies', 'people.occupancies.address', 'parts')->first())
            ->not->toBeNull()
            ->type->toBe(Values\ApplicationType::consumerIndividual())
            ->owner->is($user)->toBeTrue()
            ->group->is($user->groups->first())->toBeTrue()
            ->loan->not->toBeNull()
            ->source_external_reference->toBe('abc123def456')
            ->loan->finance_for_business_purposes->toBe('No')
            ->addresses->toHaveCount(1)
            ->occupancies->toHaveCount(1)
            ->people->toHaveCount(1)
            ->people->first()->kind_id->toEqual(Kinds\Person::individual())
            ->people->first()->name->toBe('Testy van der Test')
            ->people->first()->date_of_birth->toDateString()->toBe('1970-01-01')
            ->people->first()->email->toBe('testy.test@nodifi.test')
            ->people->first()->mobile_phone->toBe('0498765432')
            ->people->first()->drivers_licence_number->toBe('123456789')
            ->people->first()->drivers_licence_card_number->toBe('AB12345')
            ->people->first()->drivers_licence_state->toBe('South Australia')
            ->people->first()->drivers_licence_expiry->toDateString()->toBe('2025-12-31')
            ->people->first()->occupancies->toHaveCount(1)
            ->people->first()->occupancies->first()->address->street_number->toBe('1')
            ->people->first()->occupancies->first()->address->street_name->toBe('Testing')
            ->people->first()->occupancies->first()->address->street_type->toBe('Street')
            ->people->first()->occupancies->first()->address->suburb->toBe('Testingtohn')
            ->people->first()->occupancies->first()->address->state->toBe('SA')
            ->people->first()->occupancies->first()->address->postcode->toBe('5000')
            ->people->first()->occupancies->first()->address->country->toBe('Australia')
            ->parts->toHaveCount(1)
            ->parts->first()->kind_id->toBe(Kinds\Part::applicant()->value)
            ->parts->first()->priority->toBe(1);
    });

    it('can create a joint application', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => false,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::consumerJoint()->value,
            'people' => [
                [
                    'firstName' => 'Testy',
                    'lastName' => 'Test',
                    'email' => 'testy.test@nodifi.test',
                    'mobilePhone' => '0498765432',
                    'isApplicant' => true,
                    'residentialAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
                [
                    'firstName' => 'Zesty',
                    'lastName' => 'Test',
                    'email' => 'zesty.test@nodifi.test',
                    'mobilePhone' => '0487654321',
                    'isApplicant' => true,
                    'residentialAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'Testy Test')
                ->where('type', AppLoanType::consumerAsset()->value)
                ->where('applicationType', ApplicationType::consumerIndividual()->value)
                ->where('applicantType', ApplicantType::person()->value)
                ->where('isCommercial', false)
                ->where('applicationFormType', ApplicationFormType::Individual->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect(Application::with('loan', 'addresses', 'occupancies', 'people.occupancies.address', 'parts')->first())
            ->not->toBeNull()
            ->type->toBe(Values\ApplicationType::consumerIndividual())
            ->owner->is($user)->toBeTrue()
            ->group->is($user->groups->first())->toBeTrue()
            ->loan->not->toBeNull()
            ->source_external_reference->toBe('abc123def456')
            ->loan->finance_for_business_purposes->toBe('No')
            ->addresses->toHaveCount(1)
            ->occupancies->toHaveCount(1)
            ->people->toHaveCount(1)
            ->people->first()->kind_id->toEqual(Kinds\Person::individual())
            ->people->first()->name->toBe('Testy Test')
            ->people->first()->email->toBe('testy.test@nodifi.test')
            ->people->first()->mobile_phone->toBe('0498765432')
            ->people->first()->occupancies->first()->address->address_line_1->toBe('1 Testing Street')
            ->people->first()->occupancies->first()->address->suburb->toBe('Testingtohn')
            ->people->first()->occupancies->first()->address->state->toBe('SA')
            ->people->first()->occupancies->first()->address->postcode->toBe('5000')
            ->people->first()->occupancies->first()->address->country->toBe('Australia')
            ->parts->toHaveCount(1)
            ->parts->first()->kind_id->toBe(Kinds\Part::applicant()->value)
            ->parts->first()->priority->toBe(1);
    });

    it('handles consumer joint application with no second applicant', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => false,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::consumerJoint()->value,
            'people' => [
                [
                    'firstName' => 'Testy',
                    'lastName' => 'Test',
                    'email' => 'testy.test@nodifi.test',
                    'mobilePhone' => '0498765432',
                    'isApplicant' => true,
                    'residentialAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'Testy Test')
                ->where('type', AppLoanType::consumerAsset()->value)
                ->where('applicationType', ApplicationType::consumerIndividual()->value)
                ->where('applicantType', ApplicantType::person()->value)
                ->where('isCommercial', false)
                ->where('applicationFormType', ApplicationFormType::Individual->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect(Application::with('loan', 'addresses', 'occupancies', 'people.occupancies.address', 'parts')->first())
            ->not->toBeNull()
            ->type->toBe(Values\ApplicationType::consumerIndividual())
            ->owner->is($user)->toBeTrue()
            ->group->is($user->groups->first())->toBeTrue()
            ->loan->not->toBeNull()
            ->source_external_reference->toBe('abc123def456')
            ->loan->finance_for_business_purposes->toBe('No')
            ->addresses->toHaveCount(1)
            ->occupancies->toHaveCount(1)
            ->people->toHaveCount(1)
            ->people->first()->kind_id->toEqual(Kinds\Person::individual())
            ->people->first()->name->toBe('Testy Test')
            ->people->first()->email->toBe('testy.test@nodifi.test')
            ->people->first()->mobile_phone->toBe('0498765432')
            ->parts->toHaveCount(1)
            ->parts->first()->kind_id->toBe(Kinds\Part::applicant()->value)
            ->parts->first()->priority->toBe(1);
    });

    it('can create a non-borrowing spouse application', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => false,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::consumerIndividualNonBorrowingSpouse()->value,
            'people' => [
                [
                    'firstName' => 'Testy',
                    'lastName' => 'Test',
                    'email' => 'testy.test@nodifi.test',
                    'mobilePhone' => '0498765432',
                    'isApplicant' => true,
                    'residentialAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
                [
                    'firstName' => 'Zesty',
                    'lastName' => 'Test',
                    'email' => 'zesty.test@nodifi.test',
                    'mobilePhone' => '0487654321',
                    'isApplicant' => false,
                    'residentialAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'Testy Test')
                ->where('type', AppLoanType::consumerAsset()->value)
                ->where('applicationType', ApplicationType::consumerIndividual()->value)
                ->where('applicantType', ApplicantType::person()->value)
                ->where('isCommercial', false)
                ->where('applicationFormType', ApplicationFormType::Individual->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect(Application::with('loan', 'addresses', 'occupancies', 'people.occupancies.address', 'parts')->first())
            ->not->toBeNull()
            ->type->toBe(Values\ApplicationType::consumerIndividual())
            ->owner->is($user)->toBeTrue()
            ->group->is($user->groups->first())->toBeTrue()
            ->loan->not->toBeNull()
            ->source_external_reference->toBe('abc123def456')
            ->loan->finance_for_business_purposes->toBe('No')
            ->addresses->toHaveCount(1)
            ->occupancies->toHaveCount(1)
            ->people->toHaveCount(1)
            ->people->first()->kind_id->toEqual(Kinds\Person::individual())
            ->people->first()->name->toBe('Testy Test')
            ->people->first()->email->toBe('testy.test@nodifi.test')
            ->people->first()->mobile_phone->toBe('0498765432')
            ->people->first()->occupancies->first()->address->address_line_1->toBe('1 Testing Street')
            ->people->first()->occupancies->first()->address->suburb->toBe('Testingtohn')
            ->people->first()->occupancies->first()->address->state->toBe('SA')
            ->people->first()->occupancies->first()->address->postcode->toBe('5000')
            ->people->first()->occupancies->first()->address->country->toBe('Australia')
            ->parts->toHaveCount(1)
            ->parts->first()->kind_id->toBe(Kinds\Part::applicant()->value)
            ->parts->first()->priority->toBe(1);
    });

    it('can create a non-borrowing spouse without passing a second person', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => false,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::consumerIndividualNonBorrowingSpouse()->value,
            'people' => [
                [
                    'firstName' => 'Testy',
                    'lastName' => 'Test',
                    'email' => 'testy.test@nodifi.test',
                    'mobilePhone' => '0498765432',
                    'isApplicant' => true,
                    'residentialAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'Testy Test')
                ->where('type', AppLoanType::consumerAsset()->value)
                ->where('applicationType', ApplicationType::consumerIndividual()->value)
                ->where('applicantType', ApplicantType::person()->value)
                ->where('isCommercial', false)
                ->where('applicationFormType', ApplicationFormType::Individual->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect(Application::with('loan', 'addresses', 'occupancies', 'people.occupancies.address', 'parts')->first())
            ->not->toBeNull()
            ->type->toBe(Values\ApplicationType::consumerIndividual())
            ->owner->is($user)->toBeTrue()
            ->group->is($user->groups->first())->toBeTrue()
            ->loan->not->toBeNull()
            ->source_external_reference->toBe('abc123def456')
            ->loan->finance_for_business_purposes->toBe('No')
            ->addresses->toHaveCount(1)
            ->occupancies->toHaveCount(1)
            ->people->toHaveCount(1)
            ->people->first()->kind_id->toEqual(Kinds\Person::individual())
            ->people->first()->name->toBe('Testy Test')
            ->people->first()->email->toBe('testy.test@nodifi.test')
            ->people->first()->mobile_phone->toBe('0498765432')
            ->people->first()->occupancies->first()->address->address_line_1->toBe('1 Testing Street')
            ->people->first()->occupancies->first()->address->suburb->toBe('Testingtohn')
            ->people->first()->occupancies->first()->address->state->toBe('SA')
            ->people->first()->occupancies->first()->address->postcode->toBe('5000')
            ->people->first()->occupancies->first()->address->country->toBe('Australia')
            ->parts->toHaveCount(1)
            ->parts->first()->kind_id->toBe(Kinds\Part::applicant()->value)
            ->parts->first()->priority->toBe(1);
    });

    it('can create a company application', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => true,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::commercialCompany()->value,
            'businesses' => [
                [
                    'kind' => Kinds\Business::company()->label,
                    'businessLegalName' => 'Testing Widgets Pty Ltd',
                    'registeredBusinessName' => 'Really Testing Widgets',
                    'abnNumber' => '12345678901',
                    'acnNumber' => '345678901',
                    'dateRegisteredABN' => '2000-07-01T00:00:00.000Z',
                    'dateRegisteredGST' => '2000-07-01T00:00:00.000Z',
                    'businessPhoneNumber' => '0498765432',
                    'isApplicant' => true,
                    'registeredAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                    'notes' => 'This is some long text',
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'Testing Widgets Pty Ltd')
                ->where('type', AppLoanType::commercialAsset()->value)
                ->where('applicationType', ApplicationType::commercialCompany()->value)
                ->where('applicantType', ApplicantType::business()->value)
                ->where('isCommercial', true)
                ->where('applicationFormType', ApplicationFormType::Business->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect(Application::with('loan', 'addresses', 'businesses.addresses', 'parts')->withCount('people')->first())
            ->not->toBeNull()
            ->type->toBe(Values\ApplicationType::commercialCompany())
            ->owner->is($user)->toBeTrue()
            ->group->is($user->groups->first())->toBeTrue()
            ->loan->not->toBeNull()
            ->source_external_reference->toBe('abc123def456')
            ->loan->kind_id->toBe(Kinds\Loan::company()->value)
            ->loan->finance_for_business_purposes->toBe('Yes')
            ->addresses->toHaveCount(1)
            ->businesses->toHaveCount(1)
            ->businesses->first()->kind_id->toEqual(Kinds\Business::company())
            ->businesses->first()->business_legal_name->toBe('Testing Widgets Pty Ltd')
            ->businesses->first()->registered_business_name->toBe('Really Testing Widgets')
            ->businesses->first()->abn_number->toBe('12345678901')
            ->businesses->first()->acn_number->toBe('345678901')
            ->businesses->first()->date_registered_abn->toDateString()->toBe('2000-07-01')
            ->businesses->first()->date_registered_gst->toDateString()->toBe('2000-07-01')
            ->businesses->first()->notes->toBe('This is some long text')
            ->parts->toHaveCount(1)
            ->parts->first()->kind_id->toBe(Kinds\Part::applicant()->value)
            ->parts->first()->priority->toBe(1)
            ->people_count->toBe(0);
    });

    it('can create a company application with multiple people', function () {
        Event::fake(BusinessAddedToRoleTree::class);

        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => true,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::commercialCompany()->value,
            'businesses' => [
                [
                    'businessLegalName' => 'Testing Widgets Pty Ltd',
                    'registeredBusinessName' => 'Really Testing Widgets',
                    'abnNumber' => '12345678901',
                    'acnNumber' => '345678901',
                    'dateRegisteredABN' => '2000-07-01T00:00:00.000Z',
                    'dateRegisteredGST' => '2000-07-01T00:00:00.000Z',
                    'businessPhoneNumber' => '0498765432',
                    'isApplicant' => true,
                    'registeredAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
            'people' => [
                [
                    'firstName' => 'Testy',
                    'lastName' => 'Test',
                    'email' => 'testy.test@nodifi.test',
                    'mobilePhone' => '0498765432',
                    'isApplicant' => false,
                    'residentialAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
                [
                    'firstName' => 'Also',
                    'lastName' => 'Testing',
                    'email' => 'also.testing@nodifi.test',
                    'mobilePhone' => '0498765431',
                    'isApplicant' => false,
                    'residentialAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'Testing Widgets Pty Ltd')
                ->where('type', AppLoanType::commercialAsset()->value)
                ->where('applicationType', ApplicationType::commercialCompany()->value)
                ->where('applicantType', ApplicantType::business()->value)
                ->where('isCommercial', true)
                ->where('applicationFormType', ApplicationFormType::Business->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect($application = Application::with('loan')->withCount('businesses', 'people', 'parts')->first())
            ->not->toBeNull()
            ->type->toBe(Values\ApplicationType::commercialCompany())
            ->owner->is($user)->toBeTrue()
            ->group->is($user->groups->first())->toBeTrue()
            ->loan->not->toBeNull()
            // explicit assertion against default kind when none is specified
            ->businesses->first()->kind_id->toEqual(Kinds\Business::company())
            ->businesses_count->toBe(1)
            ->people_count->toBe(0)
            ->parts_count->toBe(1);

        Event::assertDispatched(fn (BusinessAddedToRoleTree $event) => $event->application->is($application));
    });

    it('can create a partnership application', function () {
        Event::fake(BusinessAddedToRoleTree::class);

        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => true,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::commercialPartnership()->value,
            'businesses' => [
                [
                    'kind' => Kinds\Business::partnership()->label,
                    'businessLegalName' => 'A Testing Partnership',
                    'registeredBusinessName' => 'The Test Is Real',
                    'abnNumber' => '12345678901',
                    'acnNumber' => '345678901',
                    'dateRegisteredABN' => '2000-07-01T00:00:00.000Z',
                    'dateRegisteredGST' => '2000-07-01T00:00:00.000Z',
                    'businessPhoneNumber' => '0498765432',
                    'isApplicant' => true,
                    'registeredAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'A Testing Partnership')
                ->where('type', AppLoanType::commercialAsset()->value)
                ->where('applicationType', ApplicationType::commercialPartnership()->value)
                ->where('applicantType', ApplicantType::business()->value)
                ->where('isCommercial', true)
                ->where('applicationFormType', ApplicationFormType::Business->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect($application = Application::with('loan', 'addresses', 'businesses.addresses', 'parts')->withCount('people')->first())
            ->not->toBeNull()
            ->type->toBe(Values\ApplicationType::commercialPartnership())
            ->owner->is($user)->toBeTrue()
            ->group->is($user->groups->first())->toBeTrue()
            ->loan->not->toBeNull()
            ->source_external_reference->toBe('abc123def456')
            ->loan->kind_id->toEqual(Kinds\Loan::partnership())
            ->loan->finance_for_business_purposes->toBe('Yes')
            ->addresses->toHaveCount(1)
            ->businesses->toHaveCount(1)
            ->businesses->first()->kind_id->toBe(Kinds\Business::partnership()->value)
            ->businesses->first()->business_legal_name->toBe('A Testing Partnership')
            ->businesses->first()->registered_business_name->toBe('The Test Is Real')
            ->businesses->first()->abn_number->toBe('12345678901')
            ->businesses->first()->acn_number->toBe('345678901')
            ->businesses->first()->date_registered_abn->toDateString()->toBe('2000-07-01')
            ->businesses->first()->date_registered_gst->toDateString()->toBe('2000-07-01')
            ->parts->toHaveCount(1)
            ->parts->first()->kind_id->toBe(Kinds\Part::applicant()->value)
            ->parts->first()->priority->toBe(1)
            ->people_count->toBe(0);

        Event::assertDispatched(fn (BusinessAddedToRoleTree $event) => $event->application->is($application));
    });

    it('can create a trust with individual trustee application', function () {
        Event::fake(BusinessAddedToRoleTree::class);

        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => true,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::commercialTrustIndividualTrustee()->value,
            'businesses' => [
                [
                    'kind' => Kinds\Business::trust()->label,
                    'businessLegalName' => 'Individual Trust, A Trusting Company',
                    'registeredBusinessName' => 'You Can Trust Us',
                    'abnNumber' => '12345678901',
                    'acnNumber' => '345678901',
                    'dateRegisteredABN' => '2000-07-01T00:00:00.000Z',
                    'dateRegisteredGST' => '2000-07-01T00:00:00.000Z',
                    'businessPhoneNumber' => '0498765432',
                    'isApplicant' => true,
                    'registeredAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
            'people' => [
                [
                    'firstName' => 'Trusty',
                    'lastName' => 'Individual',
                    'email' => 'trusty.individual@nodifi.test',
                    'mobilePhone' => '0498765432',
                    'isApplicant' => false,
                    'residentialAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'Individual Trust, A Trusting Company')
                ->where('type', AppLoanType::commercialAsset()->value)
                ->where('applicationType', ApplicationType::commercialTrustCompanyTrustee()->value)
                ->where('applicantType', ApplicantType::business()->value)
                ->where('isCommercial', true)
                ->where('applicationFormType', ApplicationFormType::Business->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect($application = Application::with('loan', 'addresses', 'businesses.addresses', 'parts')->withCount('people')->first())
            ->not->toBeNull()
            ->type->toBe(ApplicationType::commercialTrustCompanyTrustee())
            ->owner->is($user)->toBeTrue()
            ->group->is($user->groups->first())->toBeTrue()
            ->loan->not->toBeNull()
            ->source_external_reference->toBe('abc123def456')
            ->loan->kind_id->toEqual(Kinds\Loan::trust())
            ->loan->finance_for_business_purposes->toBe('Yes')
            ->addresses->toHaveCount(1)
            ->businesses->toHaveCount(1)
            ->businesses->first()->kind_id->toEqual(Kinds\Business::trust())
            ->businesses->first()->business_legal_name->toBe('Individual Trust, A Trusting Company')
            ->businesses->first()->registered_business_name->toBe('You Can Trust Us')
            ->businesses->first()->abn_number->toBe('12345678901')
            ->businesses->first()->acn_number->toBe('345678901')
            ->businesses->first()->date_registered_abn->toDateString()->toBe('2000-07-01')
            ->businesses->first()->date_registered_gst->toDateString()->toBe('2000-07-01')
            ->parts->toHaveCount(1)
            ->parts->first()->kind_id->toBe(Kinds\Part::applicant()->value)
            ->parts->first()->priority->toBe(1)
            ->people_count->toBe(0);

        Event::assertDispatched(fn (BusinessAddedToRoleTree $event) => $event->application->is($application));
    });

    it('handles trust with individual trust without trustee', function () {
        Event::fake(BusinessAddedToRoleTree::class);

        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => true,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::commercialTrustIndividualTrustee()->value,
            'businesses' => [
                [
                    'kind' => Kinds\Business::trust()->label,
                    'businessLegalName' => 'Individual Trust, A Trusting Company',
                    'registeredBusinessName' => 'You Can Trust Us',
                    'abnNumber' => '12345678901',
                    'acnNumber' => '345678901',
                    'dateRegisteredABN' => '2000-07-01T00:00:00.000Z',
                    'dateRegisteredGST' => '2000-07-01T00:00:00.000Z',
                    'businessPhoneNumber' => '0498765432',
                    'isApplicant' => true,
                    'registeredAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'Individual Trust, A Trusting Company')
                ->where('type', AppLoanType::commercialAsset()->value)
                ->where('applicationType', ApplicationType::commercialTrustCompanyTrustee()->value)
                ->where('applicantType', ApplicantType::business()->value)
                ->where('isCommercial', true)
                ->where('applicationFormType', ApplicationFormType::Business->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect($application = Application::with('loan', 'addresses', 'businesses.addresses', 'parts')->withCount('people')->first())
            ->not->toBeNull()
            ->type->toBe(ApplicationType::commercialTrustCompanyTrustee())
            ->owner->is($user)->toBeTrue()
            ->group->is($user->groups->first())->toBeTrue()
            ->loan->not->toBeNull()
            ->source_external_reference->toBe('abc123def456')
            ->loan->kind_id->toBe(Kinds\Loan::trust()->value)
            ->loan->finance_for_business_purposes->toBe('Yes')
            ->addresses->toHaveCount(1)
            ->businesses->toHaveCount(1)
            ->businesses->first()->kind_id->toEqual(Kinds\Business::trust())
            ->businesses->first()->business_legal_name->toBe('Individual Trust, A Trusting Company')
            ->businesses->first()->registered_business_name->toBe('You Can Trust Us')
            ->businesses->first()->abn_number->toBe('12345678901')
            ->businesses->first()->acn_number->toBe('345678901')
            ->businesses->first()->date_registered_abn->toDateString()->toBe('2000-07-01')
            ->businesses->first()->date_registered_gst->toDateString()->toBe('2000-07-01')
            ->parts->toHaveCount(1)
            ->parts->first()->kind_id->toBe(Kinds\Part::applicant()->value)
            ->parts->first()->priority->toBe(1)
            ->people_count->toBe(0);

        Event::assertDispatched(fn (BusinessAddedToRoleTree $event) => $event->application->is($application));
    });

    it('can create a trust with company trustee application', function () {
        Event::fake(BusinessAddedToRoleTree::class);

        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => true,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::commercialTrustCompanyTrustee()->value,
            'businesses' => [
                [
                    'kind' => Kinds\Business::trust()->label,
                    'businessLegalName' => 'Company Trust, A Trusted Company',
                    'registeredBusinessName' => 'You Can Trust Us',
                    'abnNumber' => '12345678901',
                    'acnNumber' => '345678901',
                    'dateRegisteredABN' => '2000-07-01T00:00:00.000Z',
                    'dateRegisteredGST' => '2000-07-01T00:00:00.000Z',
                    'businessPhoneNumber' => '0498765432',
                    'isApplicant' => true,
                    'registeredAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
                [
                    'kind' => Kinds\Business::trust()->label,
                    'businessLegalName' => 'Company Trustee, A Trusty Company',
                    'registeredBusinessName' => 'We Trust You',
                    'abnNumber' => '12345678901',
                    'acnNumber' => '345678901',
                    'dateRegisteredABN' => '2000-07-01T00:00:00.000Z',
                    'dateRegisteredGST' => '2000-07-01T00:00:00.000Z',
                    'businessPhoneNumber' => '0498765432',
                    'isApplicant' => false,
                    'registeredAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'Company Trust, A Trusted Company')
                ->where('type', AppLoanType::commercialAsset()->value)
                ->where('applicationType', ApplicationType::commercialTrustCompanyTrustee()->value)
                ->where('applicantType', ApplicantType::business()->value)
                ->where('isCommercial', true)
                ->where('applicationFormType', ApplicationFormType::Business->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect($application = Application::with('loan', 'addresses', 'businesses.addresses', 'parts')->withCount('people')->first())
            ->not->toBeNull()
            ->type->toBe(ApplicationType::commercialTrustCompanyTrustee())
            ->owner->is($user)->toBeTrue()
            ->group->is($user->groups->first())->toBeTrue()
            ->loan->not->toBeNull()
            ->source_external_reference->toBe('abc123def456')
            ->loan->kind_id->toBe(Kinds\Loan::trust()->value)
            ->loan->finance_for_business_purposes->toBe('Yes')
            ->addresses->toHaveCount(1)
            ->businesses->toHaveCount(1)
            ->businesses->first()->kind_id->toEqual(Kinds\Business::trust())
            ->businesses->first()->business_legal_name->toBe('Company Trust, A Trusted Company')
            ->businesses->first()->registered_business_name->toBe('You Can Trust Us')
            ->businesses->first()->abn_number->toBe('12345678901')
            ->businesses->first()->acn_number->toBe('345678901')
            ->businesses->first()->date_registered_abn->toDateString()->toBe('2000-07-01')
            ->businesses->first()->date_registered_gst->toDateString()->toBe('2000-07-01')
            ->parts->toHaveCount(1)
            ->parts->first()->kind_id->toBe(Kinds\Part::applicant()->value)
            ->parts->first()->priority->toBe(1)
            ->parts->first()->child->toBeInstanceOf(Business::class)
            ->people_count->toBe(0);

        Event::assertDispatched(fn (BusinessAddedToRoleTree $event) => $event->application->is($application));
    });

    it('handles trust with company trust without trustee', function () {
        Event::fake(BusinessAddedToRoleTree::class);

        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => true,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::commercialTrustCompanyTrustee()->value,
            'businesses' => [
                [
                    'kind' => Kinds\Business::trust()->label,
                    'businessLegalName' => 'Company Trust, A Trusted Company',
                    'registeredBusinessName' => 'You Can Trust Us',
                    'abnNumber' => '12345678901',
                    'acnNumber' => '345678901',
                    'dateRegisteredABN' => '2000-07-01T00:00:00.000Z',
                    'dateRegisteredGST' => '2000-07-01T00:00:00.000Z',
                    'businessPhoneNumber' => '0498765432',
                    'isApplicant' => true,
                    'registeredAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'Company Trust, A Trusted Company')
                ->where('type', AppLoanType::commercialAsset()->value)
                ->where('applicationType', ApplicationType::commercialTrustCompanyTrustee()->value)
                ->where('applicantType', ApplicantType::business()->value)
                ->where('isCommercial', true)
                ->where('applicationFormType', ApplicationFormType::Business->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect($application = Application::with('loan', 'addresses', 'businesses.addresses', 'parts')->withCount('people')->first())
            ->not->toBeNull()
            ->type->toBe(ApplicationType::commercialTrustCompanyTrustee())
            ->owner->is($user)->toBeTrue()
            ->group->is($user->groups->first())->toBeTrue()
            ->loan->not->toBeNull()
            ->source_external_reference->toBe('abc123def456')
            ->loan->kind_id->toBe(Kinds\Loan::trust()->value)
            ->loan->finance_for_business_purposes->toBe('Yes')
            ->addresses->toHaveCount(1)
            ->businesses->toHaveCount(1)
            ->businesses->first()->kind_id->toEqual(Kinds\Business::trust())
            ->businesses->first()->business_legal_name->toBe('Company Trust, A Trusted Company')
            ->businesses->first()->registered_business_name->toBe('You Can Trust Us')
            ->businesses->first()->abn_number->toBe('12345678901')
            ->businesses->first()->acn_number->toBe('345678901')
            ->businesses->first()->date_registered_abn->toDateString()->toBe('2000-07-01')
            ->businesses->first()->date_registered_gst->toDateString()->toBe('2000-07-01')
            ->parts->toHaveCount(1)
            ->parts->first()->kind_id->toBe(Kinds\Part::applicant()->value)
            ->parts->first()->priority->toBe(1)
            ->people_count->toBe(0);

        Event::assertDispatched(fn (BusinessAddedToRoleTree $event) => $event->application->is($application));
    });

    it('can create a sole trader application', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => true,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::commercialSoleTrader()->value,
            'people' => [
                [
                    'firstName' => 'Sole',
                    'lastName' => 'Trader',
                    'email' => 'sole.trader@nodifi.test',
                    'mobilePhone' => '0498765432',
                    'isApplicant' => true,
                    'residentialAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'Sole Trader')
                ->where('type', AppLoanType::commercialAsset()->value)
                ->where('applicationType', ApplicationType::commercialSoleTrader()->value)
                ->where('applicantType', ApplicantType::person()->value)
                ->where('isCommercial', true)
                ->where('applicationFormType', ApplicationFormType::Individual->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect(Application::with('loan', 'addresses', 'parts')->withCount('businesses')->first())
            ->not->toBeNull()
            ->type->toBe(Values\ApplicationType::commercialSoleTrader())
            ->owner->is($user)->toBeTrue()
            ->group->is($user->groups->first())->toBeTrue()
            ->loan->not->toBeNull()
            ->source_external_reference->toBe('abc123def456')
            ->loan->kind_id->toBe(Kinds\Loan::soleTrader()->value)
            ->loan->finance_for_business_purposes->toBe('Yes')
            ->addresses->toHaveCount(1)
            ->people->toHaveCount(1)
            ->people->first()->first_name->toBe('Sole')
            ->people->first()->last_name->toBe('Trader')
            ->people->first()->email->toBe('sole.trader@nodifi.test')
            ->people->first()->mobile_phone->toBe('0498765432')
            ->parts->toHaveCount(1)
            ->parts->first()->kind_id->toBe(Kinds\Part::applicant()->value)
            ->parts->first()->priority->toBe(1)
            ->parts->first()->child->toBeInstanceOf(Person::class)
            ->businesses_count->toBe(0);
    });

    it('can create a commercial lending application', function () {
        Event::fake(BusinessAddedToRoleTree::class);

        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => true,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::commercialLending()->value,
            'businesses' => [
                [
                    'businessLegalName' => 'Inject The Cash',
                    'registeredBusinessName' => 'Seriously, We Need Cash',
                    'abnNumber' => '12345678901',
                    'acnNumber' => '345678901',
                    'dateRegisteredABN' => '2000-07-01T00:00:00.000Z',
                    'dateRegisteredGST' => '2000-07-01T00:00:00.000Z',
                    'businessPhoneNumber' => '0498765432',
                    'isApplicant' => true,
                    'registeredAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'Inject The Cash')
                ->where('type', null)
                ->where('applicationType', ApplicationType::commercialLending()->value)
                ->where('applicantType', ApplicantType::business()->value)
                ->where('isCommercial', true)
                ->where('applicationFormType', ApplicationFormType::Commercial->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect($application = Application::with('loan', 'addresses', 'businesses.addresses', 'parts')->withCount('people')->first())
            ->not->toBeNull()
            ->type->toBe(Values\ApplicationType::commercialLending())
            ->owner->is($user)->toBeTrue()
            ->group->is($user->groups->first())->toBeTrue()
            ->loan->not->toBeNull()
            ->source_external_reference->toBe('abc123def456')
            ->loan->kind_id->toBe(Kinds\Loan::company()->value)
            ->loan->loan_type->toBe(Values\LoanType::unknown()->value)
            ->loan->finance_for_business_purposes->toBe('Yes')
            ->addresses->toHaveCount(1)
            ->businesses->toHaveCount(1)
            ->businesses->first()->kind_id->toEqual(Kinds\Business::company())
            ->businesses->first()->business_legal_name->toBe('Inject The Cash')
            ->businesses->first()->registered_business_name->toBe('Seriously, We Need Cash')
            ->businesses->first()->abn_number->toBe('12345678901')
            ->businesses->first()->acn_number->toBe('345678901')
            ->businesses->first()->date_registered_abn->toDateString()->toBe('2000-07-01')
            ->businesses->first()->date_registered_gst->toDateString()->toBe('2000-07-01')
            ->parts->toHaveCount(1)
            ->parts->first()->kind_id->toBe(Kinds\Part::applicant()->value)
            ->parts->first()->priority->toBe(1)
            ->people_count->toBe(0);

        Event::assertDispatched(fn (BusinessAddedToRoleTree $event) => $event->application->is($application));
    });

    it('can create a commercial lending application with multiple people', function () {
        Event::fake(BusinessAddedToRoleTree::class);

        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => true,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::commercialLending()->value,
            'businesses' => [
                [
                    'businessLegalName' => 'Inject The Cash',
                    'registeredBusinessName' => 'Seriously, We Need Cash',
                    'abnNumber' => '12345678901',
                    'acnNumber' => '345678901',
                    'dateRegisteredABN' => '2000-07-01T00:00:00.000Z',
                    'dateRegisteredGST' => '2000-07-01T00:00:00.000Z',
                    'businessPhoneNumber' => '0498765432',
                    'isApplicant' => true,
                    'registeredAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
            'people' => [
                [
                    'firstName' => 'Testy',
                    'lastName' => 'Test',
                    'email' => 'testy.test@nodifi.test',
                    'mobilePhone' => '0498765432',
                    'isApplicant' => false,
                    'residentialAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
                [
                    'firstName' => 'Also',
                    'lastName' => 'Testing',
                    'email' => 'also.testing@nodifi.test',
                    'mobilePhone' => '0498765431',
                    'isApplicant' => false,
                    'residentialAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'Inject The Cash')
                ->where('type', null)
                ->where('applicationType', ApplicationType::commercialLending()->value)
                ->where('applicantType', ApplicantType::business()->value)
                ->where('isCommercial', true)
                ->where('applicationFormType', ApplicationFormType::Commercial->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect($application = Application::with('loan')->withCount('businesses', 'people')->first())
            ->not->toBeNull()
            ->type->toBe(Values\ApplicationType::commercialLending())
            ->owner->is($user)->toBeTrue()
            ->group->is($user->groups->first())->toBeTrue()
            ->loan->not->toBeNull()
            ->businesses_count->toBe(1)
            ->people_count->toBe(0);

        Event::assertDispatched(fn (BusinessAddedToRoleTree $event) => $event->application->is($application));
    });

    it('can handle multiple businesses', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => true,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::commercialCompany()->value,
            'businesses' => [
                [
                    'businessLegalName' => 'Testing Widgets Pty Ltd',
                    'registeredBusinessName' => 'Really Testing Widgets',
                    'abnNumber' => '12345678901',
                    'acnNumber' => '345678901',
                    'dateRegisteredABN' => '2000-07-01T00:00:00.000Z',
                    'dateRegisteredGST' => '2000-07-01T00:00:00.000Z',
                    'businessPhoneNumber' => '0498765432',
                    'isApplicant' => true,
                    'registeredAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
                [
                    'businessLegalName' => 'Really Testing, Inc.',
                    'registeredBusinessName' => "We're serious about testing",
                    'abnNumber' => '23456789012',
                    'acnNumber' => '456789012',
                    'dateRegisteredABN' => '2000-07-01T00:00:00.000Z',
                    'dateRegisteredGST' => '2000-07-01T00:00:00.000Z',
                    'businessPhoneNumber' => '0497654321',
                    'isApplicant' => false,
                    'registeredAddress' => [],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'Testing Widgets Pty Ltd')
                ->where('type', AppLoanType::commercialAsset()->value)
                ->where('applicationType', ApplicationType::commercialCompany()->value)
                ->where('applicantType', ApplicantType::business()->value)
                ->where('isCommercial', true)
                ->where('applicationFormType', ApplicationFormType::Business->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect(Application::with('loan', 'addresses', 'businesses.addresses', 'parts')->first())
            ->businesses->toHaveCount(1)
            ->businesses->first()->business_legal_name->toBe('Testing Widgets Pty Ltd')
            ->businesses->first()->registered_business_name->toBe('Really Testing Widgets')
            ->businesses->first()->abn_number->toBe('12345678901')
            ->businesses->first()->acn_number->toBe('345678901')
            ->businesses->first()->date_registered_abn->toDateString()->toBe('2000-07-01')
            ->businesses->first()->date_registered_gst->toDateString()->toBe('2000-07-01')
            ->parts->toHaveCount(1)
            ->parts->first()->kind_id->toBe(Kinds\Part::applicant()->value)
            ->parts->first()->priority->toBe(1)
            ->parts->first()->child->business_legal_name->toBe('Testing Widgets Pty Ltd');
    });

    it('can create payg chattel mortgage application', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => true,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::commercialPAYGChattelMortgage()->value,
            'people' => [
                [
                    'firstName' => 'Chattel',
                    'lastName' => 'Mortgagee',
                    'email' => 'chattel.mortgagee@nodifi.test',
                    'mobilePhone' => '0498765432',
                    'isApplicant' => true,
                    'residentialAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('ownerUsername', 'testing.user')
                ->where('name', 'Chattel Mortgagee')
                ->where('type', AppLoanType::commercialAsset()->value)
                ->where('applicationType', ApplicationType::commercialPAYGChattelMortgage()->value)
                ->where('applicantType', ApplicantType::person()->value)
                ->where('isCommercial', true)
                ->where('applicationFormType', ApplicationFormType::Individual->value)
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect(Application::with('loan', 'addresses', 'people.occupancies.address', 'parts')->withCount('businesses')->first())
            ->loan->finance_for_business_purposes->toBe('Yes')
            ->addresses->toHaveCount(1)
            ->occupancies->toHaveCount(1)
            ->people->toHaveCount(1)
            ->people->first()->name->toBe('Chattel Mortgagee')
            ->people->first()->email->toBe('chattel.mortgagee@nodifi.test')
            ->people->first()->mobile_phone->toBe('0498765432')
            ->people->first()->occupancies->toHaveCount(1)
            ->people->first()->occupancies->first()->address->street_number->toBe('1')
            ->people->first()->occupancies->first()->address->street_name->toBe('Testing')
            ->people->first()->occupancies->first()->address->street_type->toBe('Street')
            ->people->first()->occupancies->first()->address->suburb->toBe('Testingtohn')
            ->people->first()->occupancies->first()->address->state->toBe('SA')
            ->people->first()->occupancies->first()->address->postcode->toBe('5000')
            ->people->first()->occupancies->first()->address->country->toBe('Australia')
            ->parts->toHaveCount(1)
            ->parts->first()->kind_id->toBe(Kinds\Part::applicant()->value)
            ->parts->first()->priority->toBe(1)
            ->businesses_count->toBe(0);
    });

    it('can set the status and stage on an application', function () {
        test()->travelTo('2025-02-13');

        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => false,
            'opportunityId' => 'abc123def456',
            'applicationType' => Values\ApplicationType::consumerIndividual()->value,
            'status' => 'Review',
            'stage' => 'Application Review',
            'people' => [
                [
                    'firstName' => 'Testy',
                    'middleName' => 'van der',
                    'lastName' => 'Test',
                    'dateOfBirth' => '1970-01-01',
                    'email' => 'testy.test@nodifi.test',
                    'mobilePhone' => '0498765432',
                    'isApplicant' => true,
                    'driversLicenceNumber' => '123456789',
                    'driversLicenceCardNumber' => 'AB12345',
                    'driversLicenceState' => 'South Australia',
                    'driversLicenceExpiry' => '2025-12-31',
                    'residentialAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('status', 'Review')
                ->where('stage', 'Application Review')
                ->etc()
            );

        assertDatabaseCount(Application::class, 1);

        expect(Application::first())
            ->not->toBeNull()
            ->status->toBe(Values\ApplicationStatus::review())
            ->stage->toBe(Values\ApplicationStage::applicationReview());
    });

    it('validates the application type', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.applications.store', [
            'userId' => $user->id,
            'groupId' => $user->groups->first()->id,
            'financeForBusinessPurposes' => false,
            'opportunityId' => 'abc123def456',
            'applicationType' => 'foo',
            'status' => 'Review',
            'stage' => 'Application Review',
            'people' => [
                [
                    'firstName' => 'Testy',
                    'middleName' => 'van der',
                    'lastName' => 'Test',
                    'dateOfBirth' => '1970-01-01',
                    'email' => 'testy.test@nodifi.test',
                    'mobilePhone' => '0498765432',
                    'isApplicant' => true,
                    'driversLicenceNumber' => '123456789',
                    'driversLicenceCardNumber' => 'AB12345',
                    'driversLicenceState' => 'South Australia',
                    'driversLicenceExpiry' => '2025-12-31',
                    'residentialAddress' => [
                        'streetNumber' => 1,
                        'streetName' => 'Testing',
                        'streetType' => 'Street',
                        'suburb' => 'Testingtohn',
                        'state' => 'SA',
                        'postcode' => '5000',
                        'country' => 'Australia',
                    ],
                ],
            ],
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['applicationType']);

        assertDatabaseCount(Application::class, 0);
    });
});
