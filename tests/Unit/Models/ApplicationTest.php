<?php

declare(strict_types=1);

use App\Actions\Applications\CommitToTerm;
use App\Calculators\StructuredPayments\AmortisationReport;
use App\Enablement\Enums\IndividualDetailsStatus;
use App\Enums\Applications\ProductType;
use App\Enums\Crm;
use App\Enums\PrivacyDisclosureStatus;
use App\Enums\ReferralType;
use App\Enums\TermSlug;
use App\Enums\YesNo;
use App\Lodata\Models as LodataModels;
use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\Business;
use App\Models\Application\Calculation;
use App\Models\Application\Calculator;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Group;
use App\Models\Application\Income;
use App\Models\Application\Kind;
use App\Models\Application\Lead;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\LenderSubmission;
use App\Models\Application\Loan;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\Models\Application\Purchase;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Model::unguard();
});

afterEach(function () {
    Model::reguard();
});

it('generates a guid when creating a new application record', function () {
    $application = Application::factory()->create();

    $this->assertNotNull($application->guid);
    $this->assertTrue(Uuid::isValid($application->guid));
});

it('uses an existing guid if it has been specified', function () {
    $application = Application::factory()->create([
        'guid' => $guid = (string) Str::uuid(),
    ]);

    $this->assertSame($guid, $application->guid);
});

it('can patch when all attributes are omitted', function () {
    $application = Application::create([
        'guid' => (string) Str::uuid(),
    ]);

    $application->update([
        'settlement_officer_name' => 'test',
    ]);

    $this->assertSame('test', $application->settlement_officer_name);
});

it('can accept null primary applicant first name', function () {
    $application = Application::factory()->create();

    tap($application->people()->create(['last_name' => 'Doe']), function (Person $person) {
        /** @var Part $part */
        $part = $person->parentParts()->create(['priority' => 1]);
        $part->kind()->associate(Kind::make(['id' => '3-2']))->save();
    });

    $this->assertEquals('Doe', $application->applicationName());
});

it('can accept null primary applicant last name', function () {
    $application = Application::factory()->create();

    tap($application->people()->create(['first_name' => 'John']), function (Person $person) {
        /** @var Part $part */
        $part = $person->parentParts()->create(['priority' => 1]);
        $part->kind()->associate(Kind::make(['id' => '3-2']))->save();
    });

    $this->assertEquals('John', $application->applicationName());
});

it('can accept blank primary applicant last name and first name', function () {
    $application = Application::factory()->create();

    tap($application->people()->create(['first_name' => ' ', 'last_name' => ' ']), function (Person $person) {
        /** @var Part $part */
        $part = $person->parentParts()->create(['priority' => 1]);
        $part->kind()->associate(Kind::make(['id' => '3-2']))->save();
    });
    $this->assertNull($application->applicationName());
});

it('can accept null primary applicant last name and first name', function () {
    $application = Application::factory()->create();

    tap($application->people()->create(['first_name' => null, 'last_name' => null]), function (Person $person) {
        /** @var Part $part */
        $part = $person->parentParts()->create(['priority' => 1]);
        $part->kind()->associate(Kind::make(['id' => '3-2']))->save();
    });

    $this->assertNull($application->applicationName());
});

it('can accept primary applicant last name and first name', function () {
    $application = Application::factory()->create();

    tap($application->people()->create(['first_name' => 'John', 'last_name' => 'Smith']), function (Person $person) {
        /** @var Part $part */
        $part = $person->parentParts()->create(['priority' => 1]);
        $part->kind()->associate(Kind::make(['id' => '3-2']))->save();
    });

    $this->assertEquals('John Smith', $application->applicationName());
});

it('can accept primary applicant and non primary applicant', function () {
    $application = Application::factory()->create();

    tap($application->people()->create(['first_name' => 'John', 'last_name' => 'Smith']), function (Person $person) {
        /** @var Part $part */
        $part = $person->parentParts()->create(['priority' => 1]);
        $part->kind()->associate(Kind::make(['id' => '3-2']))->save();
    });

    tap($application->people()->create(['first_name' => 'Jane', 'last_name' => 'Doe']), function (Person $person) {
        /** @var Part $part */
        $part = $person->parentParts()->create(['priority' => 2]);
        $part->kind()->associate(Kind::make(['id' => '3-2']))->save();
    });

    $this->assertEquals('John Smith and Jane Doe', $application->applicationName());
});

it('can accept null primary applicant name even with non primary applicant', function () {
    $application = Application::factory()->create();

    tap($application->people()->create(['first_name' => null, 'last_name' => null]), function (Person $person) {
        /** @var Part $part */
        $part = $person->parentParts()->create(['priority' => 1]);
        $part->kind()->associate(Kind::make(['id' => '3-2']))->save();
    });

    tap($application->people()->create(['first_name' => 'Jane', 'last_name' => 'Doe']), function (Person $person) {
        /** @var Part $part */
        $part = $person->parentParts()->create(['priority' => 2]);
        $part->kind()->associate(Kind::make(['id' => '3-2']))->save();
    });

    $this->assertNull($application->applicationName());
});

it('can accept primary applicant and non borrowing spouse', function () {
    $application = Application::factory()->create();

    tap($application->people()->create(['first_name' => 'John', 'last_name' => 'Smith']), function (Person $person) {
        /** @var Part $part */
        $part = $person->parentParts()->create(['priority' => 1]);
        $part->kind()->associate(Kind::make(['id' => '3-2']))->save();
    });

    tap($application->people()->create(['first_name' => 'Jane', 'last_name' => 'Doe']), function (Person $person) {
        /** @var Part $part */
        $part = $person->parentParts()->create(['priority' => 2]);
        $part->kind()->associate(Kind::make(['id' => '3-6']))->save();
    });

    $this->assertEquals('John Smith and Jane Doe', $application->applicationName());
});

it('can accept null primary applicant name even with non borrowing spouse', function () {
    $application = Application::factory()->create();

    tap($application->people()->create(['first_name' => null, 'last_name' => null]), function (Person $person) {
        /** @var Part $part */
        $part = $person->parentParts()->create(['priority' => 1]);
        $part->kind()->associate(Kind::make(['id' => '3-2']))->save();
    });

    tap($application->people()->create(['first_name' => 'Jane', 'last_name' => 'Doe']), function (Person $person) {
        /** @var Part $part */
        $part = $person->parentParts()->create(['priority' => 2]);
        $part->kind()->associate(Kind::make(['id' => '3-2']))->save();
    });

    $this->assertNull($application->applicationName());
});

it('can accept primary applicant business name', function () {
    $application = Application::factory()->create();

    tap($application->businesses()->create(['business_legal_name' => 'ABC Company']), function (Business $business) {
        /** @var Part $part */
        $part = $business->parentParts()->create(['priority' => 1]);
        $part->kind()->associate(Kind::make(['id' => '3-2']))->save();
    });

    $this->assertEquals('ABC Company', $application->applicationName());
});

it('can accept null primary applicant business name', function () {
    $application = Application::factory()->create();

    tap($application->businesses()->create(['business_legal_name' => null]), function (Business $business) {
        /** @var Part $part */
        $part = $business->parentParts()->create(['priority' => 1]);
        $part->kind()->associate(Kind::make(['id' => '3-2']))->save();
    });

    $this->assertNull($application->applicationName());
});

it('can accept blank primary applicant business name', function () {
    $application = Application::factory()->create();

    tap($application->businesses()->create(['business_legal_name' => ' ']), function (Business $business) {
        /** @var Part $part */
        $part = $business->parentParts()->create(['priority' => 1]);
        $part->kind()->associate(Kind::make(['id' => '3-2']))->save();
    });

    $this->assertNull($application->applicationName());
});

it('handles missing primary applicant when fetching name', function () {
    /** @var Application */
    $application = Application::factory()->create();

    $this->assertNull($application->applicationName());
});

it('will return the correct value of app loan type', function (
    string $loanType,
    string $businessPurposes,
    string $expected,
) {
    /** @var Application $application */
    $application = Application::factory()->create();
    $application->loan()->create([
        'loan_type' => $loanType,
        'finance_for_business_purposes' => $businessPurposes,
    ]);

    $this->assertEquals($expected, $application->appLoanType());
})->with('applicationLoanTypeProvider');

it('will return null if loan type is null', function () {
    $application = Application::factory()->create();
    $application->loan()->create(['loan_type' => null]);

    $this->assertNull($application->appLoanType());
});

it('will return the correct primary applicant if the loan kind is sole trader', function () {
    $application = Application::factory()->create();
    $application->loan()->create(['loan_type' => 'Asset Finance', 'kind_id' => '2-6']);

    tap($application->people()->create(['first_name' => 'John', 'last_name' => 'Smith']), function (Person $person) {
        /** @var Part $part */
        $part = $person->parentParts()->create(['priority' => 1]);
        $part->kind()->associate(Kind::make(['id' => '3-2']))->save();
    });

    $this->assertEquals('John Smith', $application->applicationName());
});

it('correctly identifies the referral type', function (
    ?string $form,
    $hybrid_tnf,
    ReferralType $expected,
) {
    $application = Application::factory()->create([
        'hybrid_tnf' => $hybrid_tnf,
    ]);

    $application->leads()->save(
        Lead::factory()->make([
            'form' => $form,
        ])
    );

    $this->assertSame($expected->value, $application->salesforce_referral_type);
})->with('referralTypeProvider');

it('correctly returns the referral type enum', function (
    ?string $form,
    $hybrid_tnf,
    ReferralType $expected,
) {
    $application = Application::factory()->create([
        'hybrid_tnf' => $hybrid_tnf,
    ]);

    $application->leads()->save(
        Lead::factory()->make([
            'form' => $form,
        ])
    );

    $this->assertSame($expected, $application->referral_type);
})->with('referralTypeProvider');

it('correctly identifies if it should submit to actual lender', function (
    ?string $lenderSlug,
    ?string $target,
    bool $expected,
) {
    $application = Application::factory()->create([
        'target' => $target,
    ]);

    $application->loan()->save(
        Loan::factory()->make([
            'actual_lender_quote_algorithm_slug' => $lenderSlug,
        ])
    );

    $this->assertSame($expected, $application->shouldSubmitToActualLender());
})->with('actualLenderProvider');

it('correctly gets selection lender quote algo relationship', function (
    ?string $lenderSlug,
    ?string $target,
    string $expected,
) {
    $application = Application::factory()->create([
        'target' => $target,
    ]);

    $application->loan()->save(
        Loan::factory()->make([
            'selected_lender_quote_algorithm_slug' => 'nod-asset-pepper',
            'actual_lender_quote_algorithm_slug' => $lenderSlug,
        ])
    );

    $this->assertInstanceOf(LenderQuoteAlgorithm::class, $application->selectionLenderQuoteAlgorithm());
    $this->assertSame($expected, $application->selectionLenderQuoteAlgorithm()->slug);
})->with('selectionLenderProvider');

it('determines consumer individual', function () {
    /** @var Application */
    $application = Application::factory()->create();
    $applicant = Person::factory()->primaryPerson()->applicant()->create();

    $application->people()->save($applicant);

    EnumAssertions::assertSameEnumValue(
        ApplicationType::consumerIndividual(),
        $application->refresh()->consumerAppType(),
    );
});

it('determines consumer joint app type', function () {
    /** @var Application */
    $application = Application::factory()->create();
    $applicant = Person::factory()->primaryPerson()->applicant()->create();
    $secondary = Person::factory()->secondaryPerson()->applicant()->create();

    $application->people()->saveMany([$applicant, $secondary]);

    EnumAssertions::assertSameEnumValue(
        ApplicationType::consumerJoint(),
        $application->refresh()->consumerAppType(),
    );
});

it('handles consumer app type where no people are present', function () {
    $this->assertNull(
        Application::factory()->create()->consumerAppType()
    );
});

it('determines consumer individual nbs app type', function () {
    /** @var Application */
    $application = Application::factory()->create();
    $applicant = Person::factory()->primaryPerson()->applicant()->create();
    $nbs = Person::factory()->nonBorrowingSpouse()->create();

    $application->people()->saveMany([$applicant, $nbs]);

    EnumAssertions::assertSameEnumValue(
        ApplicationType::consumerIndividualNonBorrowingSpouse(),
        $application->refresh()->consumerAppType(),
    );
});

/**
 * This scenario occurs (typically) when a Lixi package is sent across with multiple
 * people resources. We create the first as applicant, second as NBS while others
 * receive no part whatsoever. The app can be converted, if it can be loaded...
 */
it('determines consumer individual nbs app type when there are more than two people', function () {
    /** @var Application */
    $application = Application::factory()->create();
    [$applicant, $nbs, $party3, $party4] = [
        Person::factory()->primaryPerson()->applicant()->create(),
        Person::factory()->nonBorrowingSpouse()->create(),
        Person::factory()->has(Part::factory(['kind_id' => null]), 'parentParts')->create(),
        Person::factory()->has(Part::factory(['kind_id' => null]), 'parentParts')->create(),
    ];

    $application->people()->saveMany([$applicant, $nbs, $party3, $party4]);

    EnumAssertions::assertSameEnumValue(
        ApplicationType::consumerIndividualNonBorrowingSpouse(),
        $application->refresh()->consumerAppType(),
    );
});

it('determines primary business', function () {
    $this->assertTrue(
        ($primary = Business::factory()->primaryCompanyBusiness()->create())->isPrimaryBusiness()
    );

    $this->assertFalse(
        Business::factory()->commercialCompany()->create()->isPrimaryBusiness()
    );

    /** @var Application */
    $application = Application::factory()->create();
    $application->businesses()->save($primary);

    $this->assertTrue($application->primaryBusiness()->is($primary));

    $this->assertTrue(Business::primaryBusiness()->where('id', $primary->id)->exists());
});

it('identifies commercial application types', function (string $state, callable $type) {
    /** @var Loan */
    $loan = Loan::factory()->states(['withApplication', $state])->create();
    $loan->load([
        'application.businesses.parentParts',
        'application.businesses.childParts',
    ]);

    EnumAssertions::assertSameEnumValue($type(), $loan->application->commercialAppType());
})->with('commercialApplicationTypeProvider');

it('identifies a commercial application', function () {
    /** @var Application */
    $application = Application::factory()->create();
    $application->loan()->create([
        'finance_for_business_purposes' => 'Yes',
    ]);

    $this->assertTrue($application->isCommercial());
    $this->assertFalse($application->isConsumer());
});

it('identifies a consumer application', function () {
    /** @var Application */
    $application = Application::factory()->create();
    $application->loan()->create([
        'finance_for_business_purposes' => 'No',
    ]);

    $this->assertTrue($application->isConsumer());
    $this->assertFalse($application->isCommercial());
});

it('identifies consumer application when loan is missing', function () {
    /** @var Application */
    $application = Application::factory()->create();

    $this->assertNull($application->loan);
    $this->assertTrue($application->isConsumer());
    $this->assertFalse($application->isCommercial());
});

it('defaults to company trustee application type when there is no trustee', function () {
    /** @var Application */
    $application = Application::factory()->create();
    $application->loan()->save(Loan::factory()->commercial()->trust()->make());
    $trust = $application->businesses()->save(Business::factory()->trust()->make());

    AddApplicationPart::make($application)
        ->add($trust)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    expect($application->refresh()->type)->toEqual(ApplicationType::commercialTrustCompanyTrustee());
});

it('uses correct security type', function (string $kindId, string $securityType) {
    $purchase = Purchase::factory(['kind_id' => $kindId])->withApplication()->create();

    $this->assertEquals($securityType, $purchase->application->securityType());
})->with('purchaseKindProvider');

it('identifies storage path for application files', function () {
    /** @var Application */
    $application = Application::factory()->make(['guid' => 'testing-app']);

    $this->assertSame('files/testing-app', $application->file_path);
});

it('correctly fetch the active assister submission', function () {
    $application = Application::factory()->withAssisterSubmissions()->create();
    $application->assisterSubmissions->first()->update([
        'active' => 1,
    ]);
    $this->assertNotNull($application->getActiveAssisterSubmission());
});

it('correctly fetches the active lender submission', function () {
    $application = Application::factory()->create();
    $application->lenderSubmissions()->save(
        LenderSubmission::factory()->active()->create()
    );

    $this->assertInstanceOf(LenderSubmission::class, $application->getActiveLenderSubmission());
});

it('returns no active lender submission', function () {
    $application = Application::factory()->create();

    $this->assertNull($application->getActiveLenderSubmission());
});

it('identifies if the application is commercial individual', function (
    Kinds\Loan $kind,
    string $financeForBusinessPurposes,
    bool $expected,
) {
    /** @var Application */
    $application = Application::factory()->create();

    $application->loan()->save(
        Loan::factory()->create([
            'kind_id' => (string) $kind,
            'finance_for_business_purposes' => $financeForBusinessPurposes,
        ])
    );

    $this->assertSame($expected, $application->isCommercialIndividual());
})->with('commercialIndividualProvider');

it('identifies if the application is not commercial individual', function (
    Kinds\Loan $kind,
    string $financeForBusinessPurposes,
    bool $expected,
) {
    /** @var Application */
    $application = Application::factory()->create();

    $application->loan()->save(
        Loan::factory()->create([
            'kind_id' => (string) $kind,
            'finance_for_business_purposes' => $financeForBusinessPurposes,
        ])
    );

    $this->assertSame($expected, $application->isNotCommercialIndividual());
})->with('notCommercialIndividualProvider');

it('determines user can access application', function () {
    /** @var Application */
    $application = Application::factory()->owned()->create();

    /** @var User */
    $user = $application->users()->create(User::factory()->make()->toArray());

    $this->assertTrue($application->accessibleToUser($user));
    $this->assertTrue($application->accessibleToUser($user->id));
});

it('determines user cannot access application', function () {
    /** @var Application */
    $application = Application::factory()->owned()->create();

    /** @var User */
    $user = User::factory()->create();

    $this->assertFalse($application->accessibleToUser($user));
    $this->assertFalse($application->accessibleToUser($user->id));
});

it('does not allow the user to access an application when they are only attached to other applications', function () {
    /** @var Application */
    $application = Application::factory()->owned()->create();

    /** @var User */
    $user = User::factory()->create();

    Application::factory()
        ->owned()
        ->hasAttached($user)
        ->createMany(50);

    $this->assertFalse($application->accessibleToUser($user));
    $this->assertFalse($application->accessibleToUser($user->id));
});

it('fetches draft applications', function () {
    $isDraft = Application::factory()->owned()->withLoan()->create();
    $isDraft->status = ApplicationStatus::draft();
    $isDraft->save();

    Application::factory()->withLoan()->create([
        'status' => ApplicationStatus::draft(),
        'owner_user_id' => User::factory()->inactive()->create()->id,
    ]);
    Application::factory()->owned()->withLoan()->archived()->create([
        'status' => ApplicationStatus::draft(),
    ]);
    Application::factory()->owned()->create([
        'status' => ApplicationStatus::draft(),
    ]);
    Application::factory()->withLoan()->create([
        'status' => ApplicationStatus::draft(),
    ]);
    Application::factory()->owned()->withLoan()->review()->create([
        'status' => ApplicationStatus::draft(),
    ]);

    $applications = Application::drafts()->get();
    $this->assertCount(1, $applications);
    $this->assertEquals($isDraft->id, $applications->first()?->id);
});

it('identifies a credit proposal disclosure', function () {
    $application = Application::factory()->create();

    [$current] = $application->creditProposalDisclosures()->saveMany([
        CreditProposalDisclosure::factory()->current()->make(['application_id' => $application->id]),
        CreditProposalDisclosure::factory()->void()->make(['application_id' => $application->id]),
    ]);

    $this->assertTrue($application->creditProposalDisclosure->is($current));
});

it('identifies correct credit proposal disclosure', function () {
    $application = Application::factory()->create();

    [$correct, $incorrect] = $application->creditProposalDisclosures()->saveMany([
        CreditProposalDisclosure::factory()->current()->make([
            'created_at' => Date::today()->subDays(10),
        ]),
        CreditProposalDisclosure::factory()->current()->make([
            'created_at' => Date::today()->subDays(20),
        ]),
    ]);

    $this->assertTrue($application->creditProposalDisclosure->is($correct));
});

it('identifies no current credit proposal disclosure', function () {
    $this->assertNull(
        Application::factory()->has(CreditProposalDisclosure::factory(4)->void())->create()->creditProposalDisclosure
    );
});

it('returns active lender submission', function () {
    $application = Application::factory()
        ->has(LenderSubmission::factory()->active())
        ->has(LenderSubmission::factory(2)->inactive())
        ->create();

    $this->assertTrue($application->lenderSubmission->is(
        $application->lenderSubmissions()->active()->latest()->first()
    ));
});

it('identifies employment linked to an application', function () {
    /** @var Application */
    $application = Application::factory()->create();

    $application->incomes()->saveMany([
        $payg = Income::factory()->currentPaygEmployment()->create(),
        $self = Income::factory()->currentSelfEmployed()->create(),
        Income::factory()->rental()->current()->create(),
        Income::factory()->centrelink()->current()->create(),
    ]);

    $this->assertSame(4, $application->incomes()->count());

    $this->assertSame(2, $application->employments()->whereIn('id', [$payg->id, $self->id])->count());
    $this->assertSame(0, $application->employments()->whereNotIn('id', [$payg->id, $self->id])->count());
});

it('will reset the flow status if stage changed', function (): void {
    $application = Application::factory()
        ->withFlowStatuses()
        ->withLoan()
        ->create();

    $application->flowStatuses->first()->update([
        'completed' => 1,
    ]);

    $application->update([
        'status' => ApplicationStatus::submitted(),
        'stage' => ApplicationStage::won(),
    ]);

    $this->assertEquals(0, $application->refresh()->flowStatuses->first()->completed);
});

it('will reset the flow status if status changed', function (): void {
    $application = Application::factory()
        ->withFlowStatuses()
        ->withLoan()
        ->create();

    $application->flowStatuses->first()->update([
        'completed' => 1,
    ]);

    $application->update([
        'status' => ApplicationStatus::submitted(),
    ]);

    expect($application->refresh()->flowStatuses->first()->completed)->toBe(0);
});

it('will get related people parent parts', function (): void {
    $application = Application::factory()->create();
    $loan = $application->loan()->save(
        Loan::factory()->commercialEntity()->make()
    );

    $business1 = $application->businesses()->save(
        Business::factory()->primaryCompanyBusiness()->make()
    );

    $part1 = $application->parts()->save(
        Part::factory()->individualPriority1()->make()
    );

    $part1->parent()->associate($loan);
    $part1->child()->associate($business1);
    $part1->save();

    $person1 = $application->people()->save(
        Person::factory()->make()
    );

    $part2 = $application->parts()->save(
        Part::factory()->director()->make()
    );

    $part2->parent()->associate($business1);
    $part2->child()->associate($person1);
    $part2->save();

    $person2 = $application->people()->save(
        Person::factory()->make()
    );

    $part3 = $application->parts()->save(
        Part::factory()->director()->make()
    );

    $part3->parent()->associate($business1);
    $part3->child()->associate($person2);
    $part3->save();

    $this->assertEquals(2, $application->relatedPeople()->get()->count());
});

it('resolves the application type', function (Application $application, ApplicationType $type) {
    expect($application->type)->toBe($type);
})->with([
    'Consumer Individual' => [
        fn () => Application::factory()->consumerIndividual()->create(),
        fn () => ApplicationType::consumerIndividual(),
    ],
    'Consumer Individual NBS' => [
        fn () => Application::factory()->consumerIndividualNbs()->create(),
        fn () => ApplicationType::consumerIndividualNonBorrowingSpouse(),
    ],
    'Consumer Joint' => [
        fn () => Application::factory()->consumerJoint()->create(),
        fn () => ApplicationType::consumerJoint(),
    ],
    'Commercial Company' => [
        fn () => Application::factory()->withLoan([
            'finance_for_business_purposes' => YesNo::Yes->value,
            'kind_id' => Kinds\Loan::company()->value,
        ])->create(),
        fn () => ApplicationType::commercialCompany(),
    ],
    'Commercial Sole Trader' => [
        fn () => Application::factory()->commercialSoleTrader()->create(),
        fn () => ApplicationType::commercialSoleTrader(),
    ],
    'Commercial Partnership' => [
        fn () => Application::factory()->commercialPartnership()->create(),
        fn () => ApplicationType::commercialPartnership(),
    ],
    'Commercial PayG Chattel Mortgage' => [
        fn () => Application::factory()->commercialPaygChattelMortgage()->create(),
        fn () => ApplicationType::commercialPAYGChattelMortgage(),
    ],
    'Commercial Trust Individual Trustee' => [
        fn () => Application::factory()->commercialTrustIndividualTrustee()->create(),
        fn () => ApplicationType::commercialTrustIndividualTrustee(),
    ],
    'Commercial Lending' => [
        fn () => Application::factory()->commercialLending()->create(),
        fn () => ApplicationType::commercialLending(),
    ],
]);

it('resolves the application type when the type is explicitly set', function (ApplicationType $type) {
    $application = Application::factory()->create([
        'type' => $type,
    ]);

    expect($application->refresh()->type)->toBe($type);
})->with([
    'Consumer Individual' => [
        fn () => ApplicationType::consumerIndividual(),
    ],
    'Consumer Individual NBS' => [
        fn () => ApplicationType::consumerIndividualNonBorrowingSpouse(),
    ],
    'Consumer Joint' => [
        fn () => ApplicationType::consumerJoint(),
    ],
    'Commercial Company' => [
        fn () => ApplicationType::commercialCompany(),
    ],
    'Commercial Sole Trader' => [
        fn () => ApplicationType::commercialSoleTrader(),
    ],
    'Commercial Partnership' => [
        fn () => ApplicationType::commercialPartnership(),
    ],
    'Commercial PayG Chattel Mortgage' => [
        fn () => ApplicationType::commercialPAYGChattelMortgage(),
    ],
    'Commercial Trust Individual Trustee' => [
        fn () => ApplicationType::commercialTrustIndividualTrustee(),
    ],
    'Commercial Lending' => [
        fn () => ApplicationType::commercialLending(),
    ],
]);

it('has an application type that falls through to computed application type', function () {
    $application = Application::create();

    expect($application->type)->toBeNull();
    expect($application->applicationType())->toBeNull();

    $application
        ->forceFill([
            'type' => ApplicationType::commercialLending(),
        ])
        ->save();

    expect($application->refresh()->type)->toBe(ApplicationType::commercialLending());
    expect($application->applicationType())->toBe(ApplicationType::commercialLending()->value);

    $application->calculation()->save(
        Calculation::factory()->create([
            'application_type' => ApplicationType::consumerIndividual(),
        ])
    );

    expect($application->refresh()->type)->toBe(ApplicationType::commercialLending());
    expect($application->applicationType())->toBe(ApplicationType::commercialLending()->value);

    $application
        ->forceFill([
            'type' => null,
        ])
        ->save();

    expect($application->refresh()->type)->toBeNull();
    expect($application->applicationType())->toBeNull();
});

it('has an application type that resolves from the application structure when it is present', function () {
    $application = Application::factory()->consumerJoint()->create([
        'type' => (string) ApplicationType::consumerIndividualNonBorrowingSpouse(),
    ]);

    expect($application->type->value)->toBe((string) ApplicationType::consumerJoint());
});

it('will reset the flow status regardless of target value', function (
    ?string $target,
    int $expected,
) {
    $application = Application::factory()
        ->withFlowStatuses()
        ->withLoan()
        ->create([
            'target' => $target,
        ]);

    $application->flowStatuses->first()->update([
        'completed' => 1,
    ]);

    $application->update([
        'status' => ApplicationStatus::submitted(),
    ]);

    expect($application->fresh()->flowStatuses->first()->completed)->toBe($expected);
})->with([
    'Assister' => ['Assister', 0],
    'Lender' => ['Lender', 0],
    'Other' => ['Other', 0],
    'Null' => [null, 0],
    'Empty String' => [' ', 0],
]);

it('resolves the correct sms sender name', function () {
    expect(Application::factory()->create()->sms_sender)->toBe('Broker');
    expect(Application::factory()->create(['credit_officer_user_id' => User::factory()->create()->id])->sms_sender)->toBe('LMG AF');
    expect(Application::factory()->grouped(['sms_from_name' => 'ULTIMO'])->create()->sms_sender)->toBe('ULTIMO');
});

it('will calculate `actual_early_payout_date` of loan', function () {
    $application = Application::factory()
        ->withLoan([
            'actual_term_months' => 60,
        ])
        ->create([
            'settlement_date' => Date::createFromDate(2024, 07, 01),
            'actual_early_payout_date' => null,
        ]);

    expect($application->actual_early_payout_date->toDateString())
        ->toBe(Date::createFromDate(2029, 07, 01)->setTime(0, 0)->toDateString());
});

it('syncs the application to salesforce when the application early payout date changes', function () {
    Queue::fake();

    $application = Application::factory()
        ->withLoan()
        ->has(Calculator::factory()->amortisation())
        ->create();

    $application->group->update([
        'crm' => Crm::NodifiCRM,
    ]);

    $application
        ->forceFill([
            'actual_early_payout_date' => Date::now(),
        ])
        ->save();

    Queue::assertPushed(SyncTRODataToNodifiCrm::class);
    Queue::assertPushed(SyncApplicationToNodifiCrm::class);
});

it('correctly sum purchase price', function () {
    $application = Application::factory()
        ->withLoan()
        ->withPurchases([
            'purchase_price' => 50000,
        ])
        ->create();

    $application->purchases()->save(
        Purchase::factory()->make(['purchase_price' => 20000])
    );

    expect($application)->purchase_price->toFloat()->toBe(70000.0);
});

it('correctly excludes any policies with the application purchase price', function () {
    $application = Application::factory()
        ->withLoan()
        ->create();

    $application->purchases()->saveMany([
        Purchase::factory()->make(['purchase_price' => 20000]),
        Purchase::factory()->insurance()->make(['purchase_price' => 100000]),
        Purchase::factory()->warranty()->make(['purchase_price' => 100000]),
        Purchase::factory()->make(['purchase_price' => 50000]),
    ]);

    expect($application)->purchase_price->toFloat()->toBe(70000.0);
});

it('correctly pull out loan sum purchase price', function () {
    $application = Application::factory()
        ->withLoan()
        ->create();

    $application->loan->update(['sum_purchase_price' => 20000]);

    expect($application)->purchase_price->toFloat()->toBe(20000.0);
});

it('returns false for requiresBid when user not bid', function () {
    $application = Application::factory()
        ->withLoan()
        ->create();

    expect($application->requiresBid())->toBe(false);
});

it('returns true for requiresBid when user is bid and consumer app', function () {
    $actor = $this->resolveActor('user');

    $actor->userSetting()->update([
        'bid' => 1,
    ]);

    $application = Application::factory()
        ->withLoan()
        ->consumerIndividual()
        ->owned($actor)
        ->create();

    expect($application->requiresBid())->toBe(true);
});

it('returns true for requiresCpdd when user not bid and consumer app', function () {
    $actor = $this->resolveActor('user');

    $actor->userSetting()->update([
        'bid' => 0,
    ]);

    $application = Application::factory()
        ->withLoan()
        ->consumerIndividual()
        ->owned($actor)
        ->create();

    expect($application->requiresCpdd())->toBe(true);
});

it('returns true for requiresBid when loan writer is bid and app owner is not', function () {
    $actor = $this->resolveActor('user');

    $actor->userSetting()->update([
        'bid' => 0,
    ]);

    $application = Application::factory()
        ->withLoan()
        ->consumerIndividual()
        ->owned($actor)
        ->withCreditOfficer($user = User::factory()->active()->create())
        ->create();

    $user->userSetting()->update([
        'bid' => 1,
    ]);

    expect($actor->userSetting->bid)->toBe(0);
    expect($user->refresh()->userSetting->bid)->toBe(1);
    expect($application->refresh()->requiresBid())->toBe(true);
});

it('returns true for requiresCpdd when loan writer not bid and app owner is', function () {
    $actor = $this->resolveActor('user');

    $application = Application::factory()
        ->withLoan()
        ->consumerIndividual()
        ->owned($actor)
        ->withCreditOfficer($user = User::factory()->active()->create())
        ->create();

    expect($actor->userSetting->bid)->toBe(1);
    expect($user->userSetting->bid)->toBe(0);
    expect($application->requiresCpdd())->toBe(true);
});

it('returns false for requiresCpdd when business app', function () {
    $actor = $this->resolveActor('user');

    $actor->userSetting()->update([
        'bid' => 0,
    ]);

    $application = Application::factory()
        ->withLoan([
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])
        ->commercialPartnership()
        ->owned($actor)
        ->create();

    expect($application->requiresCpdd())->toBe(false);
});

it('determines we should update nodificrm when approved', function () {
    $application = Application::factory()
        ->approved()
        ->make([
            'group_id' => Group::factory()->nodifiCrm()->create(),
        ]);

    expect($application->shouldUpdateNodifiCrm())->toBeTrue();
});

it('correctly gets primary person in a commercial application', function (
    string $applicantType,
) {
    $application = Application::factory()->commercialEntity()->create();
    $application->parts()->delete();

    AddApplicationPart::make($application)
        ->add($business = $application->businesses->first())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    $person = $application->people()->save(
        Person::factory()->make()
    );

    AddApplicationPart::make($application)
        ->add($person)
        ->to($business)
        ->as(Kinds\Part::{$applicantType}())
        ->save();

    expect($application->getPrimaryPerson())->id->toBe($person->id);
})->with([
    'Director' => ['director'],
    'Partner' => ['partner'],
    'Trustee' => ['trustee'],
]);

it('correctly gets primary person in a consumer application', function () {
    $application = Application::factory()->consumerIndividualNbs()->create();
    $application->parts()->delete();

    $person = $application->people()->save(
        Person::factory()->primaryPerson()->make()
    );

    AddApplicationPart::make($application)
        ->add($person)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    $person2 = $application->people()->save(
        Person::factory()->secondaryPerson()->make()
    );

    AddApplicationPart::make($application)
        ->add($person2)
        ->to($person)
        ->as(Kinds\Part::nonBorrowingSpouse())
        ->save();

    expect($application->getPrimaryPerson())->id->toBe($person->id);
});

it('calculates the purchase deposit', function () {
    $applicationWithPurchases = Application::factory()->create();
    $applicationWithoutPurchases = Application::factory()->create();

    $applicationWithPurchases->purchases()->save(Purchase::factory()->create([
        'cash_deposit' => 100.1,
    ]));
    $applicationWithPurchases->purchases()->save(Purchase::factory()->create([
        'cash_deposit' => 200.2,
    ]));
    $applicationWithPurchases->purchases()->save(Purchase::factory()->create([
        'cash_deposit' => 300.3,
    ]));

    expect($applicationWithPurchases->purchase_deposit->toFloat())->toBe(600.6);
    expect($applicationWithoutPurchases->purchase_deposit->toFloat())->toBe(0.0);
});

it('calculates the purchase trade in amount', function () {
    $applicationWithPurchases = Application::factory()->create();
    $applicationWithoutPurchases = Application::factory()->create();

    $applicationWithPurchases->purchases()->save(Purchase::factory()->create([
        'trade_in_amount' => 100.1,
    ]));
    $applicationWithPurchases->purchases()->save(Purchase::factory()->create([
        'trade_in_amount' => 200.2,
    ]));
    $applicationWithPurchases->purchases()->save(Purchase::factory()->create([
        'trade_in_amount' => 300.3,
    ]));

    expect($applicationWithPurchases->purchase_trade_in_amount->toFloat())->toBe(600.6);
    expect($applicationWithoutPurchases->purchase_trade_in_amount->toFloat())->toBe(0.0);
});

it('calculates the purchase payout amount', function () {
    $applicationWithPurchases = Application::factory()->create();
    $applicationWithoutPurchases = Application::factory()->create();

    $applicationWithPurchases->purchases()->save(Purchase::factory()->create([
        'payout_amount' => 100.1,
    ]));
    $applicationWithPurchases->purchases()->save(Purchase::factory()->create([
        'payout_amount' => 200.2,
    ]));
    $applicationWithPurchases->purchases()->save(Purchase::factory()->create([
        'payout_amount' => 300.3,
    ]));

    expect($applicationWithPurchases->purchase_payout_amount->toFloat())->toBe(600.6);
    expect($applicationWithoutPurchases->purchase_payout_amount->toFloat())->toBe(0.0);
});

it('calculates the purchase gst', function () {
    $applicationWithPurchases = Application::factory()->create();
    $applicationWithoutPurchases = Application::factory()->create();

    $applicationWithPurchases->purchases()->save(Purchase::factory()->create([
        'gst_on_property' => 100.1,
    ]));
    $applicationWithPurchases->purchases()->save(Purchase::factory()->create([
        'gst_on_property' => 200.2,
    ]));
    $applicationWithPurchases->purchases()->save(Purchase::factory()->create([
        'gst_on_property' => 300.3,
    ]));

    expect($applicationWithPurchases->purchase_gst->toFloat())->toBe(600.6);
    expect($applicationWithoutPurchases->purchase_gst->toFloat())->toBe(0.0);
});

it('calculates the purchase stamp duty', function () {
    $applicationWithPurchases = Application::factory()->create();
    $applicationWithoutPurchases = Application::factory()->create();

    $applicationWithPurchases->purchases()->save(Purchase::factory()->create([
        'stamp_duty' => 100.1,
    ]));
    $applicationWithPurchases->purchases()->save(Purchase::factory()->create([
        'stamp_duty' => 200.2,
    ]));
    $applicationWithPurchases->purchases()->save(Purchase::factory()->create([
        'stamp_duty' => 300.3,
    ]));

    expect($applicationWithPurchases->purchase_stamp_duty->toFloat())->toBe(600.6);
    expect($applicationWithoutPurchases->purchase_stamp_duty->toFloat())->toBe(0.0);
});

it('calculates financed policies on the application', function () {
    $application = Application::factory()
        ->withLoan()
        ->create();

    $application->purchases()->saveMany([
        Purchase::factory()->insurance()->make(['purchase_price' => 10000, 'is_financed' => true]),
        Purchase::factory()->insurance()->make(['purchase_price' => 20000, 'is_financed' => false]),
        Purchase::factory()->warranty()->make(['purchase_price' => 30000, 'is_financed' => true]),
        Purchase::factory()->warranty()->make(['purchase_price' => 40000, 'is_financed' => false]),
    ]);

    expect($application)->financed_policies_amount->toFloat()->toBe(40000.0);
});

it('calculates upfront policies on the application', function () {
    $application = Application::factory()
        ->withLoan()
        ->create();

    $application->purchases()->saveMany([
        Purchase::factory()->insurance()->make(['purchase_price' => 10000, 'is_financed' => true]),
        Purchase::factory()->insurance()->make(['purchase_price' => 20000, 'is_financed' => false]),
        Purchase::factory()->warranty()->make(['purchase_price' => 30000, 'is_financed' => true]),
        Purchase::factory()->warranty()->make(['purchase_price' => 40000, 'is_financed' => false]),
    ]);

    expect($application)->upfront_policies_amount->toFloat()->toBe(60000.0);
});

it('returns the amortisation report', function () {
    $application = Application::factory()
        ->withLoan([
            'product_type' => ProductType::ChattelMortgageSSA,
            'actual_term_payments' => 60,
        ])
        ->create();

    $application = LodataModels\Application::find($application->id);

    expect($application->amortisationReport())->toBeInstanceOf(AmortisationReport::class);
});

it('does not return an amortisation report if the term is 0', function () {
    $application = Application::factory()
        ->withLoan()
        ->has(Calculator::factory()->amortisation(term: '0'))
        ->create();

    $application = LodataModels\Application::find($application->id);

    expect($application->amortisationReport())->toBeNull();
});

it('will void privacies when application credit officer changed', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->withCreditOfficer()
        ->create();

    $application->primaryApplicant()->privacyDisclosures()->save(
        $privacyDisclosure = PrivacyDisclosure::factory()->current()->create()
    );

    $application->privacyDisclosures()->save($privacyDisclosure);

    $application->update([
        'credit_officer_user_id' => User::factory()->active()->create()->id,
    ]);

    expect($privacyDisclosure->refresh()->status)->toBe(PrivacyDisclosureStatus::Void);
});

it('will void privacies when application owner changed', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->withOwner()
        ->create();

    $application->primaryApplicant()->privacyDisclosures()->save(
        $privacyDisclosure = PrivacyDisclosure::factory()->current()->create()
    );

    $application->privacyDisclosures()->save($privacyDisclosure);

    $application->update([
        'owner_user_id' => User::factory()->active()->create()->id,
    ]);

    expect($privacyDisclosure->refresh()->status)->toBe(PrivacyDisclosureStatus::Void);
});

it('will not be voided privacies when application loan writers does not change', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->withCreditOfficer()
        ->create();

    $application->primaryApplicant()->privacyDisclosures()->save(
        $privacyDisclosure = PrivacyDisclosure::factory()->current()->create()
    );

    $application->privacyDisclosures()->save($privacyDisclosure);

    $application->update([
        'status' => ApplicationStatus::approved(),
        'notes' => 'this is a noted test',
    ]);

    expect($privacyDisclosure->refresh()->status)->toBe(PrivacyDisclosureStatus::Current);
});

it('identifies when an application is a Co-Pilot application', function (Application $application, bool $expected) {
    expect($application->isCoPilot())->toBe($expected);
})->with('applicationCoPilotProvider');

it('identifies is a user is the applications referrer when set on an application', function () {
    $referrer = User::factory()->withDefaultGroup()->create();
    $hub = ReferralHub::factory()->create();

    $application = Application::factory()
        ->withReferral()
        ->withOwner()
        ->create([
            'referred_to_id' => $hub->id,
            'referred_by_id' => $referrer->id,
        ]);

    $referrerColleague = User::factory()
        ->hasAttached($referrer->defaultGroup)
        ->create([
            'default_group_id' => $referrer->defaultGroup->id,
        ]);

    expect($application->isReferredBy($application->owner))->toBeFalse()
        ->and($application->isReferredBy($referrer))->toBeTrue()
        ->and($application->isReferredBy($referrerColleague))->toBeTrue();
});

it('identifies is a user is the applications referrer when set to null', function () {
    $referrer = User::factory()->withDefaultGroup()->create();
    $hub = ReferralHub::factory()->create();

    $application = Application::factory()
        ->withReferral()
        ->withOwner()
        ->create([
            'referred_to_id' => $hub->id,
        ]);

    $referrerColleague = User::factory()
        ->hasAttached($referrer->defaultGroup)
        ->create([
            'default_group_id' => $referrer->defaultGroup->id,
        ]);

    expect($application->isReferredBy($application->owner))->toBeFalse()
        ->and($application->isReferredBy($referrer))->toBeFalse()
        ->and($application->isReferredBy($referrerColleague))->toBeFalse();
});

it('identifies is a user is the applications credit officer ', function () {
    $user = User::factory()->withDefaultGroup()->create();

    $application = Application::factory()
        ->withOwner()
        ->create([
            'credit_officer_user_id' => $user->id,
        ]);

    expect($application->hasCreditOfficer($application->owner))->toBeFalse()
        ->and($application->hasCreditOfficer($user))->toBeTrue();
});

it('can identify when a user is the applications Co-Pilot referrer or within their group', function (Application $application, bool $expected) {
    $referrerColleague = User::factory()
        ->hasAttached($group = $application->referredBy?->defaultGroup ?: Group::factory()->create())
        ->create([
            'default_group_id' => $group->id,
        ]);

    expect($application->isCoPilotReferredBy($application->referredBy ?: User::factory()->create()))->toBe($expected)
        ->and($application->isCoPilotReferredBy($referrerColleague))->toBe($expected)
        ->and($application->isCoPilotReferredBy(User::factory()->create()))->toBeFalse();
})->with('applicationCoPilotProvider');

it('correctly calculate `actual_early_payout_date` of loan with 60 loan term by default', function (
    ?int $loanTerm,
    string $expected,
) {
    $application = Application::factory()
        ->withLoan([
            'actual_term_months' => $loanTerm,
        ])
        ->create([
            'settlement_date' => Date::createFromDate(2024, 07, 01),
            'actual_early_payout_date' => null,
        ]);

    expect($application->actual_early_payout_date->toDateString())
        ->toBe($expected);
})->with([
    'Zero actual loan term' => [0, '2029-07-01'],
    'No actual loan term' => [null, '2029-07-01'],
]);

it('scope the referrals only when a `referred_by_id` set', function () {
    $user = User::factory()->active()->create();

    Application::factory()
        ->createMany([
            ['referred_by_id' => null],
            ['referred_by_id' => $user->id],
            ['referred_to_id' => ReferralHub::factory()->create()->id],
            ['referred_to_id' => ReferralHub::factory()->create()->id, 'referred_by_id' => $user->id],
        ]);

    expect(Application::referrals($user)->get())->toHaveCount(2);
});

it('returns the primary purchase', function () {
    $application = Application::factory()->create();

    Date::setTestNow('2020-01-03');

    $firstPurchase = Purchase::factory()->create([
        'purchase_price' => 10000,
    ]);

    Date::setTestNow('2020-01-02');

    $secondPurchase = Purchase::factory()->create([
        'purchase_price' => 20000,
    ]);

    Date::setTestNow('2020-01-01');

    // This purchase was created first, so it should be the primary purchase.
    $thirdPurchase = Purchase::factory()->create([
        'purchase_price' => 30000,
    ]);

    Date::setTestNow('2020-01-04');

    $application->purchases()->save($firstPurchase);
    $application->purchases()->save($secondPurchase);
    $application->purchases()->save($thirdPurchase);

    expect($application->primaryPurchase()->id)->toBe($thirdPurchase->id);
});

it('returns null when no primary purchase exists', function () {
    $application = Application::factory()->create();

    expect($application->primaryPurchase())->toBeNull();
});

dataset('applicationCoPilotProvider', [
    'Co-Pilot' => [
        fn () => Application::factory()->coPilotApplication()->create(),
        true,
    ],
    'Co-Pilot without a hub set' => [
        fn () => Application::factory()->coPilotApplication()->create([
            'referred_to_id' => null,
        ]),
        false,
    ],
    'Tick n Flick with Referred' => [
        fn () => Application::factory()->withReferral()->referred()->create([
            'referred_to_id' => ReferralHub::factory()->create()->id,
        ]),
        false,
    ],
    'Tick n Flick without Referred' => [
        fn () => Application::factory()->withReferral()->create(),
        false,
    ],
    'Consumer application not referred' => [
        fn () => Application::factory()->consumerNonBorrowingSpouse()->create(),
        false,
    ],
    'Commercial application not referred' => [
        fn () => Application::factory()->commercialEntity()->create(),
        false,
    ],
]);

it('resolves the sent status of a bid document', function (
    Factory $bid,
    string $isBidUser,
    ?IndividualDetailsStatus $expected,
) {
    $actor = $this->resolveActor('user');
    $actor->userSetting()->update([
        'bid' => $isBidUser,
    ]);

    $application = Application::factory()
        ->withLoan()
        ->owned($actor)
        ->has($bid)
        ->create();

    expect($application->bid_status)
        ->toBe($expected);
})->with([
    'non bid user' => [
        fn () => Bid::factory(),
        '0',
        fn () => null,
    ],
    'sent BID Document' => [
        fn () => Bid::factory()->sent(),
        '1',
        fn () => IndividualDetailsStatus::Sent,
    ],
    'signed BID Document' => [
        fn () => Bid::factory()->signed(),
        '1',
        fn () => IndividualDetailsStatus::Signed,
    ],
    'unsent BID Document' => [
        fn () => Bid::factory()->unsent(),
        '1',
        fn () => IndividualDetailsStatus::NotSent,
    ],
    'unsigned BID Document' => [
        fn () => Bid::factory()->sentAndUnsigned(),
        '1',
        fn () => IndividualDetailsStatus::Sent,
    ],
    'bot sent and signed BID Document' => [
        fn () => Bid::factory()->sentAndSigned(),
        '1',
        fn () => IndividualDetailsStatus::Signed,
    ],
]);

it('resolves the status of a manually signed bid document', function () {
    $actor = $this->resolveActor('user');

    $actor->userSetting()->update([
        'bid' => true,
    ]);

    $application = Application::factory()
        ->consumerIndividual()
        ->owned($actor)
        ->create();

    app(CommitToTerm::class)->__invoke(
        $application,
        $actor,
        $application->primaryApplicant(),
        TermSlug::BidDocumentManuallySigned
    );

    expect($application->bid_status)->toBe(IndividualDetailsStatus::ManuallySigned);
});

it('does not resolve the status of a manually signed bid document when a user has not manually signed', function () {
    $actor = $this->resolveActor('user');

    $actor->userSetting()->update([
        'bid' => true,
    ]);

    $application = Application::factory()
        ->consumerIndividualNbs()
        ->owned($actor)
        ->create();

    app(CommitToTerm::class)->__invoke(
        $application,
        $actor,
        $application->primaryApplicant(),
        TermSlug::BidDocumentManuallySigned
    );

    expect($application->bid_status)->toBe(IndividualDetailsStatus::NotSent);
});

it('resolves the status of a manually signed bid document when all users have manually signed', function () {
    $actor = $this->resolveActor('user');

    $actor->userSetting()->update([
        'bid' => true,
    ]);

    $application = Application::factory()
        ->consumerIndividualNbs()
        ->owned($actor)
        ->create();

    app(CommitToTerm::class)->__invoke(
        $application,
        $actor,
        $application->primaryApplicant(),
        TermSlug::BidDocumentManuallySigned
    );

    app(CommitToTerm::class)->__invoke(
        $application,
        $actor,
        $application->secondaryPerson(),
        TermSlug::BidDocumentManuallySigned
    );

    expect($application->bid_status)->toBe(IndividualDetailsStatus::ManuallySigned);
});

it('resolves the cpd status when application requires cpd', function (
    Factory $creditProposalDisclosure,
    string $isBidUser,
    ?IndividualDetailsStatus $expected,
) {
    $actor = $this->resolveActor('user');

    $actor->userSetting()->update([
        'bid' => $isBidUser,
    ]);

    $application = Application::factory()
        ->owned($actor)
        ->has($creditProposalDisclosure)
        ->create();

    expect($application->cpd_status)->toBe($expected);
})->with([
    'bid user - returns null' => [
        fn () => CreditProposalDisclosure::factory(),
        '1',
        fn () => null,
    ],
    'non-bid user with cpd' => [
        fn () => CreditProposalDisclosure::factory()->current(),
        '0',
        fn () => IndividualDetailsStatus::Sent,
    ],
    'non-bid user with void cpd' => [
        fn () => CreditProposalDisclosure::factory()->void(),
        '0',
        fn () => IndividualDetailsStatus::Void,
    ],
    'non-bid user with no cpd' => [
        fn () => CreditProposalDisclosure::factory()->count(0),
        '0',
        fn () => IndividualDetailsStatus::NotSent,
    ],
]);

it('returns fact find applicants with application user link', function () {
    $application = Application::factory()->create();
    $user = User::factory()->active()->create([
        'email' => 'test@example.com',
    ]);
    $person = Person::factory()->create([
        'email' => 'test@example.com',
        'application_id' => $application->id,
    ]);

    $application->users()->attach($user->id, [
        'person_id' => $person->id,
        'fact_find_enabled' => true,
    ]);

    expect($application->fact_find_applicants)
        ->count()->toBe(1)
        ->first()->id->toBe($person->id);
});

it('will not return a person if user person link doesn\'t exist', function () {
    $application = Application::factory()->commercialIndividual()->create();
    $user = User::factory()->active()->customer()->create();

    $application->users()->attach($user->id, [
        'fact_find_enabled' => true,
    ]);

    expect($application->findPersonByCustomerUser($user))
        ->toBeNull();
});

it('will not return a person for the application if not an active user', function () {
    $application = Application::factory()->commercialIndividual()->create();
    $user = User::factory()->inactive()->create();

    $application->users()->attach($user->id, [
        'person_id' => $application->primaryApplicant()->id,
        'fact_find_enabled' => true,
    ]);

    expect($application->findPersonByCustomerUser($user))
        ->toBeNull();
});

it('will not return a person for the application if not a customer user', function () {
    $application = Application::factory()->commercialIndividual()->create();
    $user = User::factory()->active()->create();

    $application->users()->attach($user->id, [
        'person_id' => $application->primaryApplicant()->id,
        'fact_find_enabled' => true,
    ]);

    expect($application->findPersonByCustomerUser($user))
        ->toBeNull();
});

it('will return a person for a customer user on the application', function () {
    $application = Application::factory()->commercialIndividual()->create();
    $user = User::factory()->active()->customer()->create();

    $application->users()->attach($user->id, [
        'person_id' => $personId = $application->primaryApplicant()->id,
        'fact_find_enabled' => true,
    ]);

    expect($application->findPersonByCustomerUser($user))
        ->id->toBe($personId);
});

it('will proxy partner splits through to the loan', function () {
    $application = Application::factory()
        ->withLoan([
            'actual_partner_split' => null,
        ])
        ->create();

    // Default behaviour when the split isn't set is to return 0.00
    expect($application->actual_partner_split)
        ->toBe(0.00)
        ->and($application->loan->actual_partner_split)
        ->toBeNull();

    $application->update([
        'actual_partner_split' => 1_234.56,
    ]);

    expect($application->actual_partner_split)
        ->toBe(1_234.56)
        ->and($application->loan->actual_partner_split)
        ->toBe(1_234.56);
});

it('resolves the void status of a bid document', function (
    Closure $bidsFactory,
    string $isBidUser,
    ?IndividualDetailsStatus $expected,
) {
    $actor = $this->resolveActor('user');

    $actor->userSetting()->update([
        'bid' => $isBidUser,
    ]);

    $application = Application::factory()
        ->withLoan()
        ->owned($actor)
        ->create();

    // Create bids using provided factory
    $bidsFactory($application);

    expect($application->fresh()->bid_status)
        ->toBe($expected);
})->with([
    'non bid user' => [
        function ($application) {
            Bid::factory()->count(2)->for($application)->create();
        },
        '0',
        null,
    ],

    '2nd to last bid is sent' => [
        function ($application) {
            Bid::factory()->sent()->for($application)->create(); // 1st
            Bid::factory()->unsent()->for($application)->create(); // last
        },
        '1',
        IndividualDetailsStatus::Void,
    ],

    '2nd to last bid is signed' => [
        function ($application) {
            Bid::factory()->signed()->for($application)->create(); // 1st
            Bid::factory()->unsent()->for($application)->create(); // last
        },
        '1',
        IndividualDetailsStatus::Void,
    ],

    '2nd to last bid is NOT processed' => [
        function ($application) {
            Bid::factory()->unsent()->for($application)->create(); // 1st
            Bid::factory()->unsent()->for($application)->create(); // last
        },
        '1',
        IndividualDetailsStatus::NotSent,
    ],

    'multiple bids where 2nd to last is processed' => [
        function ($application) {
            Bid::factory()->unsent()->for($application)->create();
            Bid::factory()->sent()->for($application)->create(); // 2nd to last
            Bid::factory()->unsent()->for($application)->create();
        },
        '1',
        IndividualDetailsStatus::Void,
    ],
]);

it('normalises source external reference', function (?string $reference, ?string $expected) {
    expect(Application::make([
        'source_external_reference' => $reference,
    ]))->normalised_external_reference->toBe($expected);
})->with([
    'Lixi - Engagement' => ['Lixi-3d6493c2-380f-4ef2-b1cc-d49a01405c01 (Engagement-47404-AssetFinanceReferral)', 'Engagement-47404-AssetFinanceReferral'],
    'Lixi - Referral' => ['Lixi-c3ce3ece-a6cd-4d8e-a458-1cd965a0eccc (Engagement-3133-AssetFinanceReferral)', 'Engagement-3133-AssetFinanceReferral'],
    'Lixi - Loan Scenario' => ['Lixi-5d540acd-94bc-47d1-868c-4dc9c9255b88 (LoanScenario-4797197-)', 'LoanScenario-4797197-'],
    'Loan Scenario' => ['LoanScenario-4431751-', 'LoanScenario-4431751-'],
    'NodifiCRM' => ['006Mn00000tJcy0IAC', '006Mn00000tJcy0IAC'],
    'COG' => ['cog-0001ac1e-58bd-4a27-0f69-08d9a4934470', 'cog-0001ac1e-58bd-4a27-0f69-08d9a4934470'],
    'Engagement' => ['Engagement-5310-AssetFinance', 'Engagement-5310-AssetFinance'],
    'Empty' => ['', null],
    'Null' => [null, null],
]);

/**
 * Note:
 * Loan types 'Property Finance' and 'Novated Lease' aren't really used
 * so they just return the same app loan type as 'Asset Finance'
 * because there is no accurate corresponding app-loan-type available.
 * This may change in future, in which case, the expected values can be updated here.
 */
dataset('applicationLoanTypeProvider', function () {
    return [
        // Consumer
        'Consumer - Asset' => ['Asset Finance', 'No', 'Consumer Asset'],
        'Consumer - Unsecured' => ['Unsecured', 'No', 'Personal Loan'],
        'Consumer - Property' => ['Property Finance', 'No', 'Consumer Asset'],
        'Consumer - Novated Lease' => ['Novated Lease', 'No', 'Consumer Asset'],

        // Commercial
        'Commercial - Asset' => ['Asset Finance', 'Yes', 'Commercial Asset'],
        'Commercial - Unsecured' => ['Unsecured', 'Yes', 'Business Funding'],
        'Commercial - Property' => ['Property Finance', 'Yes', 'Commercial Asset'],
        'Commercial - Novated Lease' => ['Novated Lease', 'Yes', 'Commercial Asset'],
    ];
});

dataset('referralTypeProvider', function () {
    return [
        'Hybrid' => ['Scenario', 1, ReferralType::Hybrid],
        'Tick n Flick' => ['Tick n Flick', null, ReferralType::TickFlick],
        'Co-Pilot' => [null, null,  ReferralType::CoPilot],
        'Empty state' => [null, null, ReferralType::CoPilot],
        'Empty hybrid' => [null, 1, ReferralType::Hybrid],
        'Empty Co-Pilot' => [null, 0, ReferralType::CoPilot],
        'Agility Referral' => ['Agility Referral', null, ReferralType::TickFlick],
        'NodifiCX' => ['NodifiCX', null, ReferralType::TickFlick],
        'Unbounce' => ['Unbounce', null, ReferralType::TickFlick],
    ];
});

dataset('commercialApplicationTypeProvider', function () {
    return [
        'Company' => [
            'commercialEntity',
            fn () => ApplicationType::commercialCompany(),
        ],
        'Partnership' => [
            'commercialPartnership',
            fn () => ApplicationType::commercialPartnership(),
        ],
        'PAYG chattel mortgage' => [
            'commercialChattelMortgage',
            fn () => ApplicationType::commercialPAYGChattelMortgage(),
        ],
        'Sole trader' => [
            'commercialSoleTrader',
            fn () => ApplicationType::commercialSoleTrader(),
        ],
        'Company trustee' => [
            'commercialTrust',
            fn () => ApplicationType::commercialTrustCompanyTrustee(),
        ],
        'Individual trustee' => [
            'commercialIndividualTrust',
            fn () => ApplicationType::commercialTrustIndividualTrustee(),
        ],
    ];
});

dataset('actualLenderProvider', function () {
    return [
        'Assister with lender' => ['nod-asset-angle', 'Assister', true],
        'Assister with no lender' => [null, 'Assister', false],
        'Lender' => ['nod-asset-angle', 'Lender', false],
        'Null' => ['nod-asset-angle', null, false],
    ];
});

dataset('selectionLenderProvider', function () {
    return [
        'Assister with Latitude selected lender' => ['nod-asset-latitude', 'Assister', 'nod-asset-latitude'],
        'Assister with Angle selected lender' => ['nod-asset-angle', 'Assister', 'nod-asset-angle'],
        'Assister with no lender' => [null, 'Assister', 'nod-asset-pepper'],
        'Lender' => ['nod-asset-angle', 'Lender', 'nod-asset-pepper'],
        'Null' => ['nod-asset-angle', null, 'nod-asset-pepper'],
    ];
});

dataset('purchaseKindProvider', function () {
    return [
        'Motor Vehicle' => ['9-2', 'Motor Vehicle'],
        'Marine Engine' => ['9-11', 'Leisure Goods'],
    ];
});

dataset('commercialIndividualProvider', function () {
    return [
        'Commercial - Sole Trader' => [
            fn () => Kinds\Loan::soleTrader(),
            'Yes',
            true,
        ],
        'Commercial - PAYG Chattel Mortgage' => [
            fn () => Kinds\Loan::individual(),
            'Yes',
            true,
        ],
        'Commercial - Partnership' => [
            fn () => Kinds\Loan::partnership(),
            'Yes',
            false,
        ],
        'Consumer - Individual' => [
            fn () => Kinds\Loan::individual(),
            'No',
            false,
        ],
    ];
});

dataset('notCommercialIndividualProvider', function () {
    return [
        'Commercial - Sole Trader' => [
            fn () => Kinds\Loan::soleTrader(),
            'Yes',
            false,
        ],
        'Commercial - PAYG Chattel Mortgage' => [
            fn () => Kinds\Loan::individual(),
            'Yes',
            false,
        ],
        'Commercial - Partnership' => [
            fn () => Kinds\Loan::partnership(),
            'Yes',
            true,
        ],
        'Consumer - Individual' => [
            fn () => Kinds\Loan::individual(),
            'No',
            true,
        ],
    ];
});
