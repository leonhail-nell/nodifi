<?php

declare(strict_types=1);

use App\ApplicationForms\Data\Responses\PersonData;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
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
            'personalDetails.middleName',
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

it('doesnt allow adding a person when application is for business purposes', function () {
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
        ->assertUnprocessable()
        ->assertValidationFields('person');

    expect($this->application->people)->toHaveCount(1);
});

it('adds an existing person', function () {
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

    expect($this->application->people)->toHaveCount(1);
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
