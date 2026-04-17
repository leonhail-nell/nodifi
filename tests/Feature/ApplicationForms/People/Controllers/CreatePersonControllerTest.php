<?php

declare(strict_types=1);

use App\ApplicationForms\Data\Responses\PersonData;
use App\Enums\Crm;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    Passport::actingAs($this->actor);

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);
});

it('creates a person', function () {
    postJson(
        uri: route('api.v2.applications.forms.people.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'partKind' => Part::applicant()->value,
            'personalDetails' => [
                'firstName' => 'Yeet',
                'middleName' => 'Mc',
                'lastName' => 'Yeetface',
                'phone' => '0411111111',
                'email' => 'yeet@example.com',
            ],
        ]
    )
        ->assertCreated()
        ->tap(function ($response) {
            expect($response)->toHaveDataStructure(PersonData::class);
        });

    expect($this->application->people->count())->toBeOne();

    expect($this->application->people->first())
        ->parentParts->first()->kind->id->toBe(Part::applicant()->value)
        ->first_name->toBe('Yeet')
        ->middle_name->toBe('Mc')
        ->last_name->toBe('Yeetface')
        ->mobile_phone->toBe('0411111111')
        ->email->toBe('yeet@example.com');
});

it('creates an empty person', function () {
    postJson(
        uri: route('api.v2.applications.forms.people.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'partKind' => Part::applicant()->value,
        ]
    )
        ->assertCreated()
        ->tap(function ($response) {
            expect($response)->toHaveDataStructure(PersonData::class);
        });

    expect($this->application->people->count())->toBeOne();

    expect($this->application->people->first())
        ->parentParts->first()->kind->id->toBe(Part::applicant()->value)
        ->first_name->toBeNull()
        ->middle_name->toBeNull()
        ->last_name->toBeNull()
        ->mobile_phone->toBeNull()
        ->email->toBeNull();
});

it('sets the application type', function () {
    postJson(
        uri: route('api.v2.applications.forms.people.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'partKind' => Part::applicant()->value,
        ]
    )
        ->assertCreated();

    postJson(
        uri: route('api.v2.applications.forms.people.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'partKind' => Part::nonBorrowingSpouse()->value,
        ]
    )
        ->assertCreated();

    expect($this->application->refresh()->type->value)->toBe(ApplicationType::consumerIndividualNonBorrowingSpouse()->value);
});

it('validates the payload', function () {
    postJson(
        uri: route('api.v2.applications.forms.people.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'partKind' => Part::specialPurposeVehicle()->value,
            'personalDetails' => [
                'firstName' => 'widsujjfrghpwdshjfgposdhfjgpiosdjhf;gkjhsdkf;jghsdl;hjfgp;wdhjgrf;sdhfgjnadskljfghlsdkfjhglksdjhfg;qlidshj;leakrjgnl;ksdfjg;lksdjfg;lkjsd;flgkjsd;klfgjsodifgjsdlikfjg;soidjgf;sldfjg;oisdjgirdjijgs;idfjg;sodijg;sldkfgja;iogj;sdeijg;dfjg;sjfg;sdoijfgsasdfasdfsdf',
                'middleName' => 'widsujjfrghpwdshjfgposdhfjgpiosdjhf;gkjhsdkf;jghsdl;hjfgp;wdhjgrf;sdhfgjnadskljfghlsdkfjhglksdjhfg;qlidshj;leakrjgnl;ksdfjg;lksdjfg;lkjsd;flgkjsd;klfgjsodifgjsdlikfjg;soidjgf;sldfjg;oisdjgirdjijgs;idfjg;sodijg;sldkfgja;iogj;sdeijg;dfjg;sjfg;sdoijfgasdfasdfasds',
                'lastName' => 'widsujjfrghpwdshjfgposdhfjgpiosdjhf;gkjhsdkf;jghsdl;hjfgp;wdhjgrf;sdhfgjnadskljfghlsdkfjhglksdjhfg;qlidshj;leakrjgnl;ksdfjg;lksdjfg;lkjsd;flgkjsd;klfgjsodifgjsdlikfjg;soidjgf;sldfjg;oisdjgirdjijgs;idfjg;sodijg;sldkfgja;iogj;sdeijg;dfjg;sjfg;sdoijfgsasdfasdffasd',
                'phone' => '849735604635879089073456',
                'email' => "Wait what? This isn't an email!",
            ],
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields(
            'partKind',
            'personalDetails.firstName',
            'personalDetails.lastName',
            'personalDetails.phone',
            'personalDetails.email'
        );
});

it('doesnt allow more than two people', function () {
    $this->application = Application::factory()->consumerJoint()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    postJson(
        uri: route('api.v2.applications.forms.people.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'partKind' => Part::applicant()->value,
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields('person');

    expect($this->application->people)->toHaveCount(2);
});

it('doesnt allow adding a person to a non-individual application', function () {
    $this->application = Application::factory()->withLoan()->commercialLending()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    postJson(
        uri: route('api.v2.applications.forms.people.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'partKind' => Part::applicant()->value,
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields('person');
});

it('allows adding a second person as applicant to an individual for business application', function () {
    $this->application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $this->application->loan->update([
        'finance_for_business_purposes' => YesNo::Yes->value,
    ]);

    postJson(
        uri: route('api.v2.applications.forms.people.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'partKind' => Part::applicant()->value,
        ]
    )
        ->assertCreated();

    expect($this->application->people)->toHaveCount(2);
});

it('does not allow adding a non-borrowing spouse to an individual for business application', function () {
    $this->application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $this->application->loan->update([
        'finance_for_business_purposes' => YesNo::Yes->value,
    ]);

    postJson(
        uri: route('api.v2.applications.forms.people.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'partKind' => Part::nonBorrowingSpouse()->value,
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields('partKind');

    expect($this->application->people)->toHaveCount(1);
});

it('adds an existing person and preserves its details', function () {
    $person = Person::factory()->create([
        'first_name' => 'Existing',
        'last_name' => 'Contact',
        'mobile_phone' => '0411111111',
        'email' => 'existing@example.com',
    ]);

    postJson(
        uri: route('api.v2.applications.forms.people.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'partKind' => Part::nonBorrowingSpouse()->value,
            'selectExisting' => true,
            'existingContact' => $person->id,
            'personalDetails' => [
                'firstName' => 'Should be ignored',
            ],
        ]
    )
        ->assertCreated();

    expect($this->application->people)
        ->toHaveCount(1)
        ->first()->id->toBe($person->id)
        ->first()->first_name->toBe('Existing')
        ->first()->last_name->toBe('Contact')
        ->first()->mobile_phone->toBe('0411111111')
        ->first()->email->toBe('existing@example.com');
});

it('respects the select existing flag in the payload', function () {
    $person = Person::factory()->create();

    postJson(
        uri: route('api.v2.applications.forms.people.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'partKind' => Part::nonBorrowingSpouse()->value,
            'selectExisting' => false,
            'existingContact' => $person->id,
            'personalDetails' => [
                'firstName' => 'Yeet',
            ],
        ]
    )
        ->assertCreated();

    expect($this->application->people)
        ->toHaveCount(1)
        ->first()->id->not->toBe($person->id)
        ->first()->first_name->toBe('Yeet');
});

it('does not add a person already on the loan', function () {
    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    AddApplicationPart::make($this->application)
        ->add($person = Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    postJson(
        uri: route('api.v2.applications.forms.people.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'partKind' => Part::nonBorrowingSpouse()->value,
            'selectExisting' => true,
            'existingContact' => $person->first()->id,
        ]
    )->assertCreated();

    expect($this->application->people)
        ->toHaveCount(1)
        ->first()->parentParts->first()->kind->id->toBe(Part::nonBorrowingSpouse()->value);
});

describe('NewCRM specific functionality', function () {
    beforeEach(function () {
        $group = Group::factory()->newcrm()->create();

        $this->actor = User::factory()
            ->active()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create();

        Passport::actingAs($this->actor);

        $this->application = Application::factory()->withLoan()->create([
            'owner_user_id' => $this->actor->id,
            'group_id' => $group->id,
        ]);
    });

    it('requires first name and last name when creating a new person', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::applicant()->value,
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('personalDetails.firstName', 'personalDetails.lastName');
    });

    it('does not require first name and last name when selecting existing', function () {
        $individual = Individual::factory()
            ->ownedByBrokerGroup($this->actor->defaultGroup)
            ->create();

        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::nonBorrowingSpouse()->value,
                'selectExisting' => true,
                'existingIndividual' => $individual->id,
            ]
        )
            ->assertCreated();
    });

    it('creates a person and linked individual', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::applicant()->value,
                'personalDetails' => [
                    'firstName' => 'Yeet',
                    'middleName' => 'Mc',
                    'lastName' => 'Yeetface',
                    'phone' => '0411111111',
                    'email' => 'yeet@example.com',
                ],
            ]
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response)->toHaveDataStructure(PersonData::class);
            });

        expect($this->application->people->count())->toBeOne();

        $person = $this->application->people->first();

        expect($person)
            ->parentParts->first()->kind->id->toBe(Part::applicant()->value)
            ->first_name->toBe('Yeet')
            ->middle_name->toBe('Mc')
            ->last_name->toBe('Yeetface')
            ->mobile_phone->toBe('0411111111')
            ->email->toBe('yeet@example.com')
            ->individual_id->not->toBeNull();

        $individual = Individual::find($person->individual_id);

        expect($individual)
            ->first_name->toBe('Yeet')
            ->middle_name->toBe('Mc')
            ->last_name->toBe('Yeetface')
            ->email->toBe('yeet@example.com')
            ->owning_user_id->toBe($this->actor->id)
            ->owning_broker_group_id->toBe($this->actor->default_group_id);
    });

    it('adds an existing individual', function () {
        $individual = Individual::factory()
            ->ownedByBrokerGroup($this->actor->defaultGroup)
            ->create([
                'first_name' => 'Existing',
                'last_name' => 'Individual',
            ]);

        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::nonBorrowingSpouse()->value,
                'selectExisting' => true,
                'existingIndividual' => $individual->id,
            ]
        )
            ->assertCreated();

        expect($this->application->people)
            ->toHaveCount(1)
            ->first()->individual_id->toBe($individual->id);
    });

    it('requires existingContact or existingIndividual when selectExisting is true', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::applicant()->value,
                'selectExisting' => true,
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('existingContact', 'existingIndividual');
    });

    it('validates existingIndividual exists', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::applicant()->value,
                'selectExisting' => true,
                'existingIndividual' => '999999999999999999',
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('existingIndividual');
    });

    it('validates existingIndividual belongs to the users group', function () {
        $otherGroup = Group::factory()->newcrm()->create();

        $individual = Individual::factory()
            ->ownedByBrokerGroup($otherGroup)
            ->create();

        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::applicant()->value,
                'selectExisting' => true,
                'existingIndividual' => $individual->id,
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('existingIndividual');
    });

    it('does not require existingContact when selectExisting is true', function () {
        $individual = Individual::factory()
            ->ownedByBrokerGroup($this->actor->defaultGroup)
            ->create();

        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::nonBorrowingSpouse()->value,
                'selectExisting' => true,
                'existingIndividual' => $individual->id,
            ]
        )
            ->assertCreated();
    });

    it('respects the selectExisting flag', function () {
        $individual = Individual::factory()
            ->ownedByBrokerGroup($this->actor->defaultGroup)
            ->create([
                'first_name' => 'Existing',
                'last_name' => 'Individual',
            ]);

        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::nonBorrowingSpouse()->value,
                'selectExisting' => false,
                'existingIndividual' => $individual->id,
                'personalDetails' => [
                    'firstName' => 'New',
                    'lastName' => 'Person',
                ],
            ]
        )
            ->assertCreated();

        expect($this->application->people)
            ->toHaveCount(1)
            ->first()->individual_id->not->toBe($individual->id)
            ->first()->first_name->toBe('New');
    });

    it('requires existingContact when selectExisting is true for non-NewCRM users', function () {
        $this->actor = $this->resolveActor('user');

        Passport::actingAs($this->actor);

        $this->application = Application::factory()->withLoan()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::applicant()->value,
                'selectExisting' => true,
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('existingContact');
    });

    it('prohibits existingIndividual for non-NewCRM users', function () {
        $this->actor = $this->resolveActor('user');

        Passport::actingAs($this->actor);

        $this->application = Application::factory()->withLoan()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $individual = Individual::factory()
            ->ownedByBrokerGroup($this->actor->defaultGroup)
            ->create();

        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::applicant()->value,
                'selectExisting' => true,
                'existingIndividual' => $individual->id,
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('existingIndividual');
    });

    it('does not require existingIndividual when selectExisting is true', function () {
        $this->actor = $this->resolveActor('user');

        Passport::actingAs($this->actor);

        $this->application = Application::factory()->withLoan()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $person = Person::factory()->create();

        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::nonBorrowingSpouse()->value,
                'selectExisting' => true,
                'existingContact' => $person->id,
            ]
        )
            ->assertCreated();
    });

    it('does not create an individual when creating a person', function () {
        $this->actor = $this->resolveActor('user');

        Passport::actingAs($this->actor);

        $this->application = Application::factory()->withLoan()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::applicant()->value,
                'personalDetails' => [
                    'firstName' => 'Yeet',
                    'lastName' => 'Yeetface',
                ],
            ]
        )
            ->assertCreated();

        expect($this->application->people)
            ->toHaveCount(1)
            ->first()->individual_id->toBeNull();
    });

    it('rejects providing both existingContact and existingIndividual', function () {
        $person = Person::factory()->create();

        $individual = Individual::factory()
            ->ownedByBrokerGroup($this->actor->defaultGroup)
            ->create();

        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::applicant()->value,
                'selectExisting' => true,
                'existingContact' => $person->id,
                'existingIndividual' => $individual->id,
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('existingContact', 'existingIndividual');
    });

    it('does not prevent duplicate individuals on CRM groups', function () {
        Individual::factory()
            ->ownedByBrokerGroup($this->actor->defaultGroup)
            ->create([
                'first_name' => 'Duplicate',
                'last_name' => 'Person',
            ]);

        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::applicant()->value,
                'personalDetails' => [
                    'firstName' => 'Duplicate',
                    'lastName' => 'Person',
                ],
            ]
        )
            ->assertCreated();

        expect($this->application->people)
            ->toHaveCount(1)
            ->first()->first_name->toBe('Duplicate')
            ->first()->individual_id->not->toBeNull();

        expect(Individual::where('owning_broker_group_id', $this->actor->default_group_id)->count())->toBe(2);
    });

    it('allows creating new person & individual when select existing is not set and both existing contacts are not set with previous request payload', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::applicant()->value,
                'existingContact' => '',
                'selectExisting' => false,
                'personalDetails' => [
                    'firstName' => 'New',
                    'lastName' => 'Person',
                    'email' => 'test@spouse.com',
                    'middleName' => '',
                    'phone' => '0431313131',
                ],
            ]
        )
            ->assertCreated();

        expect($this->application->people)
            ->toHaveCount(1)
            ->and($this->application->people->first())
            ->first_name->toBe('New')
            ->last_name->toBe('Person')
            ->email->toBe('test@spouse.com')
            ->mobile_phone->toBe('0431313131')
            ->individual_id->not->toBeNull();
    });

    it('allows creating new person when select existing is not set and the existing contact is not set with full request payload', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::applicant()->value,
                'existingContact' => '',
                'selectExisting' => false,
                'existingIndividual' => '',
                'duplicateChecked' => false,
                'personalDetails' => [
                    'firstName' => 'New',
                    'lastName' => 'Person',
                    'email' => 'test@spouse.com',
                    'middleName' => '',
                    'phone' => '0431313131',
                ],
            ]
        )
            ->assertCreated();

        expect($this->application->people)
            ->toHaveCount(1)
            ->and($this->application->people->first())
            ->first_name->toBe('New')
            ->last_name->toBe('Person')
            ->email->toBe('test@spouse.com')
            ->mobile_phone->toBe('0431313131')
            ->individual_id->not->toBeNull();
    });

    it('preserves existing person details and does not make a new individual contact when selecting existing contact', function () {
        $person = Person::factory()->create([
            'first_name' => 'Original',
            'last_name' => 'Person',
            'mobile_phone' => '0400000000',
            'email' => 'original@example.com',
        ]);

        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::nonBorrowingSpouse()->value,
                'selectExisting' => true,
                'existingContact' => $person->id,
                'duplicateChecked' => false,
                'existingIndividual' => '',
                'personalDetails' => [
                    'firstName' => 'Should be ignored',
                    'lastName' => 'Should be ignored',
                    'email' => 'should-be-ignored@example.com',
                    'phone' => '0499999999',
                ],
            ]
        )
            ->assertCreated();

        expect($this->application->people)
            ->toHaveCount(1)
            ->and($this->application->people->first())
            ->id->toBe($person->id)
            ->first_name->toBe('Original')
            ->last_name->toBe('Person')
            ->mobile_phone->toBe('0400000000')
            ->email->toBe('original@example.com')
            ->individual_id->toBeNull();
    });

    it('does not recreate the individual when the existing contact already has one', function () {
        $individual = Individual::factory()
            ->ownedByBrokerGroup($this->actor->defaultGroup)
            ->create([
                'first_name' => 'Linked',
                'last_name' => 'Person',
            ]);

        $person = Person::factory()->create([
            'first_name' => 'Linked',
            'last_name' => 'Person',
            'individual_id' => $individual->id,
        ]);

        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::nonBorrowingSpouse()->value,
                'selectExisting' => true,
                'existingContact' => $person->id,
            ]
        )
            ->assertCreated();

        expect($this->application->people)
            ->toHaveCount(1)
            ->first()->individual_id->toBe($individual->id)
            ->and(Individual::where('owning_broker_group_id', $this->actor->default_group_id)->count())
            ->toBe(1);
    });
});

describe('customer portal user access', function () {
    beforeEach(function () {
        $this->actor = tap(User::factory()->active()->customer()->create(), function (User $user) {
            $group = Group::factory()
                ->newcrm()
                ->create();

            $user->defaultGroup()->associate($group);
            $user->groups()->attach($group);
        });

        Passport::actingAs($this->actor);

        $this->application = Application::factory()
            ->withLoan()
            ->hasAttached($this->actor)
            ->create([
                'group_id' => $this->actor->default_group_id,
            ]);
    });

    it('does not require first name and last name even with NewCRM group', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::applicant()->value,
            ]
        )
            ->assertCreated();
    });

    it('can create a person without NewCRM access', function () {
        $this->actor->defaultGroup->forceFill([
            'crm' => Crm::MyCRM,
        ])->save();

        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::applicant()->value,
                'personalDetails' => [
                    'firstName' => 'Portal',
                    'lastName' => 'User',
                    'phone' => '0411111111',
                    'email' => 'portal@example.com',
                ],
            ]
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(PersonData::class)
                    ->and($response->json())
                    ->name->toBe('Portal User')
                    ->phone->toBe('0411111111')
                    ->email->toBe('portal@example.com');
            });
    });

    it('does not create an individual when creating a person even with NewCRM access', function () {
        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::applicant()->value,
                'personalDetails' => [
                    'firstName' => 'Portal',
                    'lastName' => 'User',
                    'phone' => '0411111111',
                    'email' => 'portal@example.com',
                ],
            ]
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(PersonData::class)
                    ->and($response->json())
                    ->name->toBe('Portal User')
                    ->phone->toBe('0411111111')
                    ->email->toBe('portal@example.com');
            });

        expect($this->actor->defaultGroup->individuals()->count())
            ->toBe(0)
            ->and($this->application->people->first())
            ->individual_id->toBeNull();
    });

    it('skips duplicate checking for newcrm groups if for a customer user', function () {
        Individual::factory()
            ->ownedByBrokerGroup($this->actor->defaultGroup)
            ->create([
                'first_name' => 'Duplicate',
                'last_name' => 'Person',
            ]);

        postJson(
            uri: route('api.v2.applications.forms.people.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'partKind' => Part::applicant()->value,
                'personalDetails' => [
                    'firstName' => 'Duplicate',
                    'lastName' => 'Person',
                ],
            ]
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(PersonData::class)
                    ->and($response->json())
                    ->name->toBe('Duplicate Person');
            });

        expect($this->application->people)
            ->toHaveCount(1)
            ->first()->individual_id->toBeNull();
    });
});
