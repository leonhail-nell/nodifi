<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Lixi\Actions\AssociateLead;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use App\NodifiCRM\Jobs\PushApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\PushLeadToNodifiCrm;
use App\User;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Request;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

beforeEach(function () {
    User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]);
});

describe(AssociateLead::class, function () {
    it('associates a lead with an application', function () {
        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521439-tnf-company')))
            ->setReferralType(Form::tickNFlick());

        $this->invokeAction(AssociateLead::class, $traveler);

        expect($traveler->getApplication()->lead)->not->toBeNull();
    });

    it('correctly sets person part when application is company', function () {
        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521439-tnf-company')))
            ->setReferralType(Form::tickNFlick());

        $this->invokeAction(AssociateLead::class, $traveler);

        expect($traveler->getApplication()->lead->person_1_part)->toBe(Part::director()->value);
    });

    it('correctly sets person part when application is individual', function () {
        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440-tnf')))
            ->setReferralType(Form::tickNFlick());

        $this->invokeAction(AssociateLead::class, $traveler);

        expect($traveler->getApplication()->lead->person_1_part)->toBe(Part::applicant()->value);
    });

    it('will trigger creation of the lead when the application is associated with a referralHub', function () {
        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440-tnf')))
            ->setReferralType(Form::tickNFlick())
            ->setReferralHub(ReferralHub::factory()->create());

        $this->invokeAction(AssociateLead::class, $traveler);

        expect($traveler->getApplication()->lead->person_1_part)->toBe(Part::applicant()->value);
    });

    it('handles company applicant only having a mobile office phone', function () {
        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-8706-asset-finance-referral')))
            ->setReferralType(Form::tickNFlick());

        $this->invokeAction(AssociateLead::class, $traveler);
    })->throwsNoExceptions();

    it('handles each of the loan types when submitting', function (?string $setLoanValue, YesNo $businessPurposes, string $loanType) {
        $hub = ReferralHub::factory()->create();

        $traveller = LixiTraveler::make()
            ->setApplication(
                Application::factory()->create()
            )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-8949-sole-trader')))
            ->setReferralHub($hub)
            ->setReferralType(Form::myCrmTickFlick());

        $associateLead = new AssociateLead(Request::create('', 'POST', [
            'referralHubId' => $hub->id,
            'referralTypeId' => null,
            'loans' => [
                'loanType' => $setLoanValue,
            ],
        ]));
        $associateLead($traveller, fn () => null);

        expect($traveller->getApplication()->lead)
            ->form->toBe(Form::myCrmTickFlick())
            ->loan_type->toBe($loanType)
            ->finance_for_business_purposes->toBe($businessPurposes->value);

        $this->invokeAction(AssociateLead::class, $traveller);
    })->with([
        'Commercial Asset' => ['CommercialAsset', YesNo::Yes, 'Asset Finance'],
        'Consumer Asset' => ['ConsumerAsset', YesNo::No, 'Asset Finance'],
        'Business Funding' => ['BusinessFunding', YesNo::Yes,  'Unsecured'],
        'Personal Loan' => ['PersonalLoan', YesNo::No, 'Unsecured'],
        'Novated Lease' => ['NovatedLease', YesNo::No, 'Novated Lease'],
        'Handles Null' => [null, YesNo::No, 'Asset Finance'],
    ]);

    it('throws a validation exception when the lead details are missing', function () {
        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440-missing-first-name')))
            ->setReferralType(Form::tickNFlick());

        $this->invokeAction(AssociateLead::class, $traveler);
    })->throws(ValidationException::class);

    it('handles fallback of a trust applicant without trustee information', function () {
        $traveler = LixiTraveler::make()
            ->setApplication(Application::factory()->create())
            ->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/engagement-20985-asset-finance-referral')))
            ->setReferralHub(ReferralHub::factory()->create())
            ->setReferralType(Form::myCrmCoPilot());

        $this->invokeAction(AssociateLead::class, $traveler);

        expect($traveler->getApplication())
            ->lead->application_type->toEqual(ApplicationType::consumerIndividual());
    });

    it('marks lead as already expanded to prevent duplicate loan creation', function () {
        $traveler = LixiTraveler::make()
            ->setApplication(Application::factory()->create())
            ->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521439-tnf-company')))
            ->setReferralType(Form::tickNFlick());

        $this->invokeAction(AssociateLead::class, $traveler);

        expect($traveler->getApplication())
            ->lead->expanded->toBe(1);
    });

    it('will trigger a job to send to NodifiCRM as an opportunity when sent a hub id set in config', function () {
        $this->withoutDefer();

        Queue::fake([
            CreateFoldersForApplication::class,
            PushApplicationToNodifiCrm::class,
            PushLeadToNodifiCrm::class,
        ]);

        $lmgaf = ReferralHub::factory()
            ->for(Group::factory()->nodifiCrm())
            ->withReferralAgreementExecutor()
            ->create([
                'name' => 'LMGAF',
            ]);

        config()->set('referral-hubs.hub_ids_direct_opportunity_creation', [
            $lmgaf->id,
        ]);

        $traveler = LixiTraveler::make()
            ->setApplication(Application::factory()->for($lmgaf->group)->referred()->for($lmgaf, 'referredTo')->create())
            ->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521439-tnf-company')))
            ->setReferralType(Form::myCrmTickFlick())
            ->setReferralHub($lmgaf);

        $this->invokeAction(AssociateLead::class, $traveler);

        expect($traveler->getApplication())
            ->referred_to_id->toBe($lmgaf->id)
            ->group->id->toBe($lmgaf->group_id);

        Queue::assertNotPushed(PushLeadToNodifiCrm::class);
        Queue::assertPushed(PushApplicationToNodifiCrm::class, 1);
    });

    it('will trigger a job to send to NodifiCRM as a lead when sent another Referral Hub using MyCRM', function () {
        $this->withoutDefer();
        Queue::fake([
            CreateFoldersForApplication::class,
            PushApplicationToNodifiCrm::class,
            PushLeadToNodifiCrm::class,
        ]);

        ReferralHub::factory()
            ->for(Group::factory()->nodifiCrm())
            ->withReferralAgreementExecutor()
            ->create([
                'name' => 'LMGAF',
                'supports_co_pilot' => true,
            ]);

        $otherHub = ReferralHub::factory()
            ->for(Group::factory()->nodifiCrm())
            ->withReferralAgreementExecutor()
            ->create([
                'name' => 'Other Hub',
                'supports_co_pilot' => false,
            ]);

        $traveler = LixiTraveler::make()
            ->setApplication(Application::factory()->for($otherHub->group)->referred()->for($otherHub, 'referredTo')->create())
            ->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521439-tnf-company')))
            ->setReferralType(Form::myCrmTickFlick())
            ->setReferralHub($otherHub);

        $this->invokeAction(AssociateLead::class, $traveler);

        expect($traveler->getApplication())
            ->referred_to_id->toBe($otherHub->id)
            ->group->id->toBe($otherHub->group_id);

        Queue::assertPushed(PushLeadToNodifiCrm::class, 1);
        Queue::assertNotPushed(PushApplicationToNodifiCrm::class);
    });

    it('will not trigger the job to send to NodifiCRM if form type is a co-pilot from MyCRM', function () {
        $this->withoutDefer();
        Queue::fake([
            CreateFoldersForApplication::class,
            PushApplicationToNodifiCrm::class,
            PushLeadToNodifiCrm::class,
        ]);

        $lmgaf = ReferralHub::factory()
            ->for(Group::factory()->nodifiCrm())
            ->withReferralAgreementExecutor()
            ->create([
                'name' => 'LMGAF',
                'supports_co_pilot' => true,
            ]);

        $traveler = LixiTraveler::make()
            ->setApplication(Application::factory()->for($lmgaf->group)->referred()->for($lmgaf, 'referredTo')->create())
            ->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521439-tnf-company')))
            ->setReferralType(Form::myCrmCoPilot())
            ->setReferralHub($lmgaf);

        $this->invokeAction(AssociateLead::class, $traveler);

        expect($traveler->getApplication())
            ->referred_to_id->toBe($lmgaf->id)
            ->group->id->toBe($lmgaf->group_id);

        Queue::assertNotPushed(PushLeadToNodifiCrm::class);
        Queue::assertNotPushed(PushApplicationToNodifiCrm::class);
    });

    it('stores introducer details via introducer id when present', function () {
        Queue::fake();

        $introducer = User::factory()
            ->for(Group::factory([
                'name' => 'Loan Introduction Group',
                'abn' => '1023456789',
            ]), 'defaultGroup')
            ->active()
            ->create([
                'email' => 'loan.introducer@nodifi.test',
                'first_name' => 'Loan',
                'last_name' => 'Introducer',
                'phone' => '0498765432',
            ]);

        $traveler = LixiTraveler::make()
            ->setApplication($application = Application::factory()->create())
            ->setLixiPackage(LixiPackage::make([
                'Package' => [
                    'Content' => [
                        'Application' => [
                            'PersonApplicant' => [
                                [
                                    '@ApplicantType' => 'Borrower',
                                    'Contact' => [
                                        'EmailAddress' => [
                                            [
                                                '@Email' => 'first.borrower@nodifi.test',
                                            ],
                                        ],
                                        'Mobile' => [
                                            '@Number' => '0487654321',
                                        ],
                                    ],
                                    'PersonName' => [
                                        '@FirstName' => 'Person',
                                        '@Surname' => 'Applicant',
                                    ],
                                ],
                            ],
                            'SalesChannel' => [
                                'Introducer' => [
                                    '@IntroducerID' => $introducer->email,
                                ],
                            ],
                        ],
                    ],
                ],
            ]));

        $this->invokeAction(AssociateLead::class, $traveler);

        expect($application)
            ->lead->not->toBeNull()
            ->lead->introducer_first_name->toBe('Loan')
            ->lead->introducer_last_name->toBe('Introducer')
            ->lead->introducer_email->toBe('loan.introducer@nodifi.test')
            ->lead->introducer_phone->toBe('0498765432')
            ->lead->introducer_business_name->toBe('Loan Introduction Group')
            ->lead->introducer_business_abn->toBe('1023456789');
    });

    it('stores introducer details via introducer contact when present', function () {
        Queue::fake();

        $traveler = LixiTraveler::make()
            ->setApplication($application = Application::factory()->create())
            ->setLixiPackage(LixiPackage::make([
                'Package' => [
                    'Content' => [
                        'Application' => [
                            'PersonApplicant' => [
                                [
                                    '@ApplicantType' => 'Borrower',
                                    'Contact' => [
                                        'EmailAddress' => [
                                            [
                                                '@Email' => 'first.borrower@nodifi.test',
                                            ],
                                        ],
                                        'Mobile' => [
                                            '@Number' => '0487654321',
                                        ],
                                    ],
                                    'PersonName' => [
                                        '@FirstName' => 'Person',
                                        '@Surname' => 'Applicant',
                                    ],
                                ],
                            ],
                            'SalesChannel' => [
                                'Introducer' => [
                                    '@ContactName' => 'Loan Options-Introducer',
                                    '@CompanyName' => 'Loan Options Broker',
                                ],
                            ],
                        ],
                    ],
                ],
            ]));

        $this->invokeAction(AssociateLead::class, $traveler);

        expect($application)
            ->lead->not->toBeNull()
            ->lead->introducer_first_name->toBe('Loan')
            ->lead->introducer_last_name->toBe('Options-Introducer')
            ->lead->introducer_email->toBeNull()
            ->lead->introducer_phone->toBeNull()
            ->lead->introducer_business_name->toBe('Loan Options Broker')
            ->lead->introducer_business_abn->toBeNull();
    });

    it('handles missing introducer with referral hub set', function () {
        Queue::fake();

        $traveler = LixiTraveler::make()
            ->setApplication($application = Application::factory()->create())
            ->setLixiPackage(LixiPackage::make([
                'Package' => [
                    'Content' => [
                        'Application' => [
                            'PersonApplicant' => [
                                [
                                    '@ApplicantType' => 'Borrower',
                                    'Contact' => [
                                        'EmailAddress' => [
                                            [
                                                '@Email' => 'first.borrower@nodifi.test',
                                            ],
                                        ],
                                        'Mobile' => [
                                            '@Number' => '0487654321',
                                        ],
                                    ],
                                    'PersonName' => [
                                        '@FirstName' => 'Person',
                                        '@Surname' => 'Applicant',
                                    ],
                                ],
                            ],
                            'SalesChannel' => [],
                        ],
                    ],
                ],
            ]))
            ->setReferralHub(ReferralHub::factory()->create());

        $this->invokeAction(AssociateLead::class, $traveler);

        expect($application)
            ->lead->not->toBeNull()
            ->lead->introducer_first_name->toBeNull()
            ->lead->introducer_last_name->toBeNull()
            ->lead->introducer_email->toBeNull()
            ->lead->introducer_phone->toBeNull()
            ->lead->introducer_business_name->toBeNull()
            ->lead->introducer_business_abn->toBeNull();
    });

    it('creates lead for a valid lead publisher', function () {
        Queue::fake();

        test()->withoutDefer();

        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->for(Group::factory()->nodifiCrm())->owned()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/loan-options-pkg-jt89os6fdd')));

        $this->invokeAction(AssociateLead::class, $traveler);

        expect($traveler->getApplication()->lead)
            ->not->toBeNull()
            ->form->toEqual(Form::loanOptions());

        Queue::assertPushed(PushLeadToNodifiCrm::class);
    });

    it('supports company lead with referenced contact', function () {
        Queue::fake();

        test()->withoutDefer();

        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->for(Group::factory()->nodifiCrm())->owned()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/loan-options-pkg-rni63ycz4q')));

        $this->invokeAction(AssociateLead::class, $traveler);

        expect($traveler->getApplication()->lead)
            ->not->toBeNull()
            ->form->toEqual(Form::loanOptions())
            ->person_1_first_name->toBe('Chris')
            ->person_1_last_name->toBe('SimsTesting1206')
            ->person_1_email->toBe('chris.sims@lmg.test')
            ->person_1_mobile->toBe('0498765432');

        Queue::assertPushed(PushLeadToNodifiCrm::class);
    });
});
