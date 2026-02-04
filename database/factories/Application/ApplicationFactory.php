<?php

namespace Database\Factories\Application;

use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\GstMethod;
use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\AssisterSubmission;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\Models\Application\Box;
use App\Models\Application\Business;
use App\Models\Application\CommercialEnquiry;
use App\Models\Application\Commitment;
use App\Models\Application\CreditPaper;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Expense;
use App\Models\Application\FinancialLog;
use App\Models\Application\Group;
use App\Models\Application\Income;
use App\Models\Application\Lead;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Models\Application\Occupancy;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Models\Application\Reference;
use App\Models\Application\ReferralHub;
use App\Models\Application\ScheduledPayment;
use App\Models\Application\Sub;
use App\Models\Application\Term;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Flex\Flow;
use App\Models\Flex\FlowStatus;
use App\Nodifi\CalculationEngine;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

class ApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'guid' => $this->faker->uuid(),
            'group_id' => Group::factory()->canOwnApplications(),
            'owner_user_id' => null,
            'target' => null,
            'status' => $this->faker->randomElement(config('values.application_statuses')),
            'stage' => $this->faker->randomElement(config('values.application_stages')),
            'archived_at' => null,
            'fact_find_locked' => false,
        ];
    }

    public function guest()
    {
        return $this->state(fn () => [
            'owner_user_id' => null,
        ]);
    }

    public function ungrouped()
    {
        return $this->state(fn () => [
            'group_id' => null,
        ]);
    }

    public function owned(?User $user = null)
    {
        return $this->state(fn () => [
            'owner_user_id' => $user?->id ?: User::factory()->active()->withDefaultGroup(),
        ]);
    }

    public function referred()
    {
        return $this->state(fn () => [
            'referred_by_id' => User::factory()->withDefaultGroup()->groupAppManager()->active()->referralAgreementExecutor()->create(),
        ]);
    }

    public function grouped(array $attributes = [])
    {
        return $this->state(fn () => [
            'group_id' => Group::factory()->canOwnApplications()->create($attributes),
        ]);
    }

    public function appSummary()
    {
        return $this->state(fn () => [
            'credit_officer_name' => 'Test Credit Officer Name',
            'settlement_officer_name' => 'Test Settlement Officer Name',
            'settlement_date' => '2022-07-23',
            'approval_date' => '2022-08-23',
            'submitted_to_assister_date' => '2022-08-23',
            'submitted_to_lender_date' => '2022-08-19',
            'approval_condition' => 'Approved',
            'settlement_docs_req' => 'Documents Settled',
            'updated_at' => '2022-08-25 06:05:38',
        ]);
    }

    public function targetLender()
    {
        return $this->state(fn () => [
            'target' => ApplicationTarget::lender(),
            'status' => ApplicationStatus::draft(),
            'stage' => ApplicationStage::active(),
        ]);
    }

    public function targetAssister()
    {
        return $this->state(fn () => [
            'target' => ApplicationTarget::assister(),
            'status' => ApplicationStatus::draft(),
            'stage' => ApplicationStage::active(),
        ]);
    }

    public function targetOther()
    {
        return $this->state(fn () => [
            'target' => ApplicationTarget::other(),
            'status' => ApplicationStatus::draft(),
            'stage' => ApplicationStage::active(),
        ]);
    }

    public function targetNone()
    {
        return $this->state(fn () => [
            'target' => null,
            'status' => ApplicationStatus::draft(),
            'stage' => ApplicationStage::active(),
        ]);
    }

    public function review()
    {
        return $this->afterCreating(function (Application $application) {
            $application->status = ApplicationStatus::review();
            $application->stage = ApplicationStage::active();
            $application->save();
        });
    }

    public function draft()
    {
        return $this->afterCreating(function (Application $application) {
            $application->status = ApplicationStatus::draft();
            $application->stage = ApplicationStage::active();
            $application->save();
            $application->sub()->create();
            $application->users()->attach($application->owner_user_id);
        });
    }

    public function drafts()
    {
        return $this->draft();
    }

    public function submitted()
    {
        return $this->afterCreating(function (Application $application) {
            $application->status = ApplicationStatus::submitted();
            $application->sub()->save(Sub::factory()->submitted()->make());
            $application->users()->attach($application->owner_user_id);
            $application->save();
        });
    }

    public function approved()
    {
        return $this->afterCreating(function (Application $application) {
            $application->status = ApplicationStatus::approved();
            $application->sub()->save(Sub::factory()->submitted()->make());
            $application->users()->attach($application->owner_user_id);
            $application->save();
        });
    }

    public function committed()
    {
        return $this->afterCreating(function (Application $application) {
            $application->status = ApplicationStatus::committed();
            $application->sub()->save(Sub::factory()->submitted()->make());
            $application->users()->attach($application->owner_user_id);
            $application->save();
        });
    }

    public function settled()
    {
        return $this->afterCreating(function (Application $application) {
            $application->status = ApplicationStatus::closedWon();
            $application->sub()->save(Sub::factory()->settled()->make());
            $application->users()->attach($application->owner_user_id);
            $application->save();
        });
    }

    public function lost()
    {
        return $this->afterCreating(function (Application $application) {
            $application->status = ApplicationStatus::closedLost();
            $application->sub()->save(Sub::factory()->lost()->make());
            $application->users()->attach($application->owner_user_id);
            $application->save();
        });
    }

    public function won(): self
    {
        return $this->afterCreating(fn (Application $application) => $application->update([
            'status' => ApplicationStatus::closedWon(),
            'stage' => ApplicationStage::closedWon(),
        ]));
    }

    public function archived()
    {
        return $this->afterCreating(function (Application $application) {
            $application->users()->attach($application->owner_user_id);
        })->state(fn () => [
            'archived_at' => Date::now(),
        ]);
    }

    public function scenario()
    {
        return $this->afterCreating(function (Application $application) {
            $application->leads()->save(Lead::factory()->scenario()->make());
            $application->sub()->save(Sub::factory()->scenario()->make());
            $application->users()->attach($application->owner_user_id);
            $application->update([
                'status' => null,
                'stage' => null,
            ]);
        });
    }

    public function commercialLending()
    {
        return $this->afterCreating(function (Application $application) {
            $application->type = ApplicationType::commercialLending();
            $application->save();
        });
    }

    public function withOwner()
    {
        return $this->afterCreating(function (Application $application) {
            $application->owner()->associate(
                User::factory()->active()->create()
            )->save();
        });
    }

    public function withAddresses()
    {
        return $this->afterCreating(function (Application $application) {
            $application->addresses()->save(
                Address::factory()->make()
            );
        });
    }

    public function withAssets()
    {
        return $this->afterCreating(function (Application $application) {
            $application->assets()->save(
                Asset::factory()->make()
            );
        });
    }

    public function withBox()
    {
        return $this->afterCreating(function (Application $application) {
            $application->box()->save(
                Box::factory()->make()
            );
        });
    }

    public function withBusinesses()
    {
        return $this->afterCreating(function (Application $application) {
            $application->businesses()->save(
                Business::factory()->make()
            );
        });
    }

    public function withExpenses()
    {
        return $this->afterCreating(function (Application $application) {
            $application->expenses()->save(
                Expense::factory()->make()
            );
        });
    }

    public function withIncomes()
    {
        return $this->afterCreating(function (Application $application) {
            $application->incomes()->save(
                Income::factory()->make()
            );
        });
    }

    public function withLiabilities()
    {
        return $this->afterCreating(function (Application $application) {
            $application->liabilities()->save(
                Liability::factory()->make()
            );
        });
    }

    public function withLoan(array $attributes = [])
    {
        return $this->afterCreating(function (Application $application) use ($attributes) {
            $application->loan()->createQuietly($attributes);
        });
    }

    public function withOccupancies()
    {
        return $this->afterCreating(function (Application $application) {
            $application->occupancies()->save(
                Occupancy::factory()->withAddress()->withPerson()->make()
            );
        });
    }

    public function withParts()
    {
        return $this->afterCreating(function (Application $application) {
            $application->parts()->save(
                Part::factory()->make()
            );
        });
    }

    public function withPeople()
    {
        return $this->afterCreating(function (Application $application) {
            $application->people()->save(
                Person::factory()->make()
            );
        });
    }

    public function withPurchases(array $attributes = [])
    {
        return $this->afterCreating(function (Application $application) use ($attributes) {
            $application->purchases()->save(
                Purchase::factory()->make($attributes)
            );
        });
    }

    public function withReferences()
    {
        return $this->afterCreating(function (Application $application) {
            $application->references()->save(
                Reference::factory()->make()
            );
        });
    }

    public function withBid(array $parameters = [])
    {
        return $this->afterCreating(function (Application $application) use ($parameters) {
            $application->bid()->save(
                Bid::factory()->make($parameters)
            );
        });
    }

    public function withCpd()
    {
        return $this->afterCreating(function (Application $application) {
            $application->creditProposalDisclosure()->save(
                CreditProposalDisclosure::factory()->make()
            );
        });
    }

    public function withBidLenders()
    {
        return $this->afterCreating(function (Application $application) {
            $bid = $application->bid()->save(
                Bid::factory()->make()
            );

            $bid->bidLenders()->save(
                BidLender::factory()->make()
            );
        });
    }

    public function withLeads()
    {
        return $this->afterCreating(function (Application $application) {
            $application->leads()->save(
                Lead::factory()->make()
            );
        });
    }

    public function withLenderSubmissions()
    {
        return $this->afterCreating(function (Application $application) {
            $application->lenderSubmissions()->save(
                LenderSubmission::factory()->make()
            );
        });
    }

    public function withCommercialEnquiry()
    {
        return $this->afterCreating(function (Application $application) {
            $application->commercialEnquiry()->save(
                CommercialEnquiry::factory()->make()
            );
        });
    }

    public function withCommitments()
    {
        return $this->afterCreating(function (Application $application) {
            $commitment = $application->commitments()->save(
                Commitment::factory()->make([
                    'committer_user_id' => $application->owner_user_id,
                    'application_id' => $application->id,
                ])
            );

            $commitment->terms()->sync(Term::all());
        });
    }

    public function withInactiveLenderSubmissionsNowFinance()
    {
        return $this->afterCreating(function (Application $application) {
            $application->lenderSubmissions()->save(
                LenderSubmission::factory()->inactiveLenderNowFinance()->make()
            );
        });
    }

    public function withActiveLenderSubmissionsNowFinance()
    {
        return $this->afterCreating(function (Application $application) {
            $application->lenderSubmissions()->save(
                LenderSubmission::factory()->activeLenderNowFinance()->make()
            );
        });
    }

    public function withActiveLenderSubmission(LenderSlug $lender)
    {
        return $this->afterCreating(function (Application $application) use ($lender) {
            $application->lenderSubmissions()->save(
                LenderSubmission::factory()->activeLender($lender)->make()
            );
        });
    }

    public function withActiveLenderSubmissionsNotNowFinance()
    {
        return $this->afterCreating(function (Application $application) {
            $application->lenderSubmissions()->save(
                LenderSubmission::factory()->activeLenderNotNowFinance()->make()
            );
        });
    }

    public function withActiveLenderSubmissionsSnowCapital()
    {
        return $this->afterCreating(function (Application $application) {
            $application->lenderSubmissions()->save(
                LenderSubmission::factory()->activeLenderSnowCapital()->make()
            );
        });
    }

    public function withAssisterSubmissions()
    {
        return $this->afterCreating(function (Application $application) {
            $application->assisterSubmissions()->save(
                AssisterSubmission::factory()->make()
            );
        });
    }

    public function withActiveAssisterSubmissions()
    {
        return $this->afterCreating(function (Application $application) {
            $application->assisterSubmissions()->save(
                AssisterSubmission::factory()
                    ->active()
                    ->withExternalData()
                    ->make()
            );
        });
    }

    public function withSetOpportunityIdActiveAssisterSubmissions()
    {
        return $this->afterCreating(function (Application $application) {
            $application->assisterSubmissions()->save(
                AssisterSubmission::factory()->active()->setSfOpportunityId()->make()
            );
        });
    }

    public function withLoanSelectedLenderNowFinance()
    {
        return $this->afterCreating(function (Application $application) {
            $application->loan()->save(
                Loan::factory()->consumer()->unsecured()->make([
                    'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::NowFinance->value),
                    'selected_lender_quote_algorithm_slug' => 'api-personal-now-finance',
                ])
            );
        });
    }

    public function withLoanSelectedLenderPlenti(array $parameters = [])
    {
        return $this->afterCreating(function (Application $application) use ($parameters) {
            $application->loan()->save(
                Loan::factory()->consumer()->secured()->make([
                    ...$parameters,
                    'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Plenti->value),
                    'selected_lender_quote_algorithm_slug' => 'api-personal-plenti',
                ])
            );
        });
    }

    public function withLoanSelectedLenderSocietyOne()
    {
        return $this->afterCreating(function (Application $application) {
            $application->loan()->save(
                Loan::factory()->consumer()->unsecured()->make([
                    'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::SocietyOne->value),
                    'selected_lender_quote_algorithm_slug' => 'api-personal-society-one',
                ])
            );
        });
    }

    public function withLoanSelectedLenderMorrisAsset()
    {
        return $this->afterCreating(function (Application $application) {
            $application->loan()->save(
                Loan::factory()->commercial()->secured()->make([
                    'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Morris->value),
                    'selected_lender_quote_algorithm_slug' => 'nod-asset-morris',
                ])
            );
        });
    }

    public function withLoanSelectedLenderPlentiAsset()
    {
        return $this->afterCreating(function (Application $application) {
            $application->loan()->save(
                Loan::factory()->consumer()->secured()->make([
                    'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Plenti->value),
                    'selected_lender_quote_algorithm_slug' => 'nod-asset-plenti',
                ])
            );
        });
    }

    public function withLoanSelectedLenderPlentiPersonal()
    {
        return $this->afterCreating(function (Application $application) {
            $application->loan()->save(
                Loan::factory()->consumer()->unsecured()->make([
                    'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Plenti->value),
                    'selected_lender_quote_algorithm_slug' => 'api-personal-plenti',
                ])
            );
        });
    }

    public function withLoanSelectedLenderPepperConsumer()
    {
        return $this->afterCreating(function (Application $application) {
            $application->loan()->save(
                Loan::factory()->consumer()->secured()->make([
                    'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper->value),
                    'selected_lender_quote_algorithm_slug' => 'nod-asset-pepper-consumer',
                ])
            );
        });
    }

    public function withLoanSelectedLenderPepperCommercial()
    {
        return $this->afterCreating(function (Application $application) {
            $application->loan()->save(
                Loan::factory()->commercial()->secured()->make([
                    'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper->value),
                    'selected_lender_quote_algorithm_slug' => 'nod-asset-pepper',
                ])
            );
        });
    }

    public function withFlowStatuses()
    {
        return $this->afterCreating(function (Application $application) {
            $application->flowStatuses()->save(
                FlowStatus::factory()->make()
            );
        });
    }

    public function withFlowStatusesMarketingFlow()
    {
        return $this->afterCreating(function (Application $application) {
            $flowStatus = $application->flowStatuses()->save(
                FlowStatus::factory()->make()
            );
            $flowStatus->flow()->associate(
                Flow::factory()->flowMarketing()->create()
            )->save();
        });
    }

    public function withFlowStatusesInviteFlowTag()
    {
        return $this->afterCreating(function (Application $application) {
            $flowStatus = $application->flowStatuses()->save(
                FlowStatus::factory()->make()
            );
            $flowStatus->flow()->associate(
                Flow::factory()->b2cConsumerFlowWithTag()->create()
            )->save();
        });
    }

    public function withTickNFlick()
    {
        return $this->afterCreating(function (Application $application) {
            $application->leads()->save(Lead::factory()->tickNFlick()->create());
        });
    }

    public function whereIsBarney()
    {
        return $this->afterCreating(function (Application $application) {
            $application->sub()->create();
            $application->leads()->save(Lead::factory()->make([
                'name' => 'Barney Rubble',
                'person_1_first_name' => 'Barney',
                'person_1_last_name' => 'Barneyson',
            ]));
            $application->businesses()->save(Business::factory()->make([
                'business_legal_name' => 'Barnacle Barney and Sons',
                'registered_business_name' => 'Barney Barnacle Pty Ltd',
            ]));
            $application->people()->save(Person::factory()->make([
                'first_name' => 'Barney',
                'last_name' => 'Stinson',
            ]));
            $application->users()->attach($application->owner_user_id);
        });
    }

    public function withCreditOfficer(?User $user = null)
    {
        return $this->state(fn () => [
            'credit_officer_user_id' => $user ?? User::factory()->active(),
        ]);
    }

    public function withPrimaryIndividualApplicant(array $person = [])
    {
        return $this->afterCreating(function (Application $application) use ($person) {
            /** @var \App\Models\Application\Person */
            $person = $application->people()->create([
                'email' => $person['email'] ?? 'leo.mcgarry@westwing.test',
                'gender' => $person['gender'] ?? 'Male',
                'first_name' => $person['first_name'] ?? 'Leopold',
                'last_name' => $person['last_name'] ?? 'McGarry',
                'mobile_phone' => $person['mobile_phone'] ?? '0400123456',
                'preferred_name' => $person['preferred_name'] ?? 'Leo',
                'date_of_birth' => $person['date_of_birth'] ?? '1948-02-05',
                'title' => $person['title'] ?? 'Mr',
            ]);

            $application->loan()->save(Loan::factory()->consumerIndividual()->make());

            AddApplicationPart::make($application)
                ->add($person)
                ->toLoan()
                ->asPrimaryApplicant()
                ->save();
        });
    }

    public function withApplicantCreatedFromIndividual(Individual $individual)
    {
        return $this->afterCreating(function (Application $application) use ($individual) {
            /** @var \App\Models\Application\Person */
            $person = $application->people()->create([
                'email' => $individual->email,
                'first_name' => $individual->first_name,
                'last_name' => $individual->last_name,
                'mobile_phone' => $individual->phone->value(),
                'preferred_name' => $individual->preferred_name,
                'date_of_birth' => $individual->date_of_birth,
                'individual_id' => $individual->id,
            ]);

            $application->loan()->save(Loan::factory()->consumerIndividual()->make());

            AddApplicationPart::make($application)
                ->add($person)
                ->toLoan()
                ->asPrimaryApplicant()
                ->save();
        });
    }

    public function withApplicantCreatedFromOrganisation(Organisation $organisation)
    {
        return $this->afterCreating(function (Application $application) use ($organisation) {
            $business = $application->businesses()->create([
                'organisation_id' => $organisation->id,
            ]);

            $application->loan()->save(Loan::factory()->commercialEntity()->make());

            AddApplicationPart::make($application)
                ->add($business)
                ->toLoan()
                ->asPrimaryApplicant()
                ->save();
        });
    }

    public function withCommercialApplicant(Kinds\Business $kind, array $business = [])
    {
        return $this->afterCreating(function (Application $application) use ($kind, $business) {
            /** @var \App\Models\Application\Business */
            $business = $application->businesses()->create([
                'kind_id' => $kind->value,
                'business_legal_name' => $business['business_legal_name'] ?? 'Collier Mills',
                'abn_number' => $business['abn_number'] ?? '00002249998',
                'acn_number' => $business['acn_number'] ?? '002249998',
                'business_phone_number' => $business['business_phone_number'] ?? null,
                'registered_business_name' => $business['registered_business_name'] ?? null,
                'nature_of_business' => $business['nature_of_business'] ?? null,
                'gst_registered' => $business['gst_registered'] ?? null,
            ]);

            $loan = $application->loan()->forceCreate([
                'kind_id' => match (true) {
                    $kind->isCompany() => Kinds\Loan::company(),
                    $kind->isTrust() => Kinds\Loan::trust(),
                    $kind->isPartnership() => Kinds\Loan::partnership(),
                },
                'finance_for_business_purposes' => YesNo::Yes->value,
            ]);

            AddApplicationPart::make($application)
                ->add($business)
                ->toLoan()
                ->asPrimaryApplicant()
                ->save();

            if ($kind->isTrust()) {
                AddApplicationPart::make($application)
                    ->add($application->businesses()->save(Business::factory()->companyTrustee()->make()))
                    ->to($business)
                    ->as(Kinds\Part::trustee())
                    ->save();
            }
        });
    }

    public function withCompanyApplicant(array $company = [])
    {
        return $this->withCommercialApplicant(Kinds\Business::company(), $company);
    }

    public function withTrustApplicant(array $trust = [])
    {
        return $this->withCommercialApplicant(Kinds\Business::trust(), $trust);
    }

    public function withPartnershipApplicant(array $partnership = [])
    {
        return $this->withCommercialApplicant(Kinds\Business::partnership(), $partnership);
    }

    public function consumerIndividual()
    {
        return $this->afterCreating(function (Application $application) {
            /** @var \App\Models\Application\Loan $loan */
            $loan = $application->loan()->save(
                Loan::factory()->consumerIndividual()->make()
            );

            /** @var \App\Models\Application\Person $person */
            $person = $application->people()->save(
                Person::factory()->consumerIndividual()->make()
            );

            $part = $application->parts()->save(
                Part::factory()->consumerIndividual()->make()
            );

            $part->parent()->associate($loan);
            $part->child()->associate($person);
            $part->save();

            /** @var \App\Models\Application\Address $address */
            $address = $application->addresses()->save(
                Address::factory()->make()
            );

            /** @var \App\Models\Application\Occupancy $occupancy */
            $occupancy = $application->occupancies()->save(
                Occupancy::factory()->current()->make([
                    'start_date' => Date::now()->subDays(30),
                ])
            );

            $occupancy->address()->associate($address);
            $occupancy->person()->associate($person);
            $occupancy->save();

            /** @var \App\Models\Application\Address $address2 */
            $address2 = $application->addresses()->save(
                Address::factory()->make()
            );

            /** @var \App\Models\Application\Occupancy $occupancy2 */
            $occupancy2 = $application->occupancies()->save(
                Occupancy::factory()->previous()->make([
                    'start_date' => Date::now()->subDays(31)->subYears(3),
                    'end_date' => Date::now()->subDays(31),
                ])
            );

            $occupancy2->address()->associate($address2);
            $occupancy2->person()->associate($person);
            $occupancy2->save();

            /** @var \App\Models\Application\Income $income */
            $income = $application->incomes()->save(
                Income::factory()->consumerIndividual()->make()
            );

            $income->people()->attach($person);
            $income->save();

            /** @var \App\Models\Application\Expense $expense3 */
            $expense = $application->expenses()->save(
                Expense::factory()->livingExpenses()->make()
            );

            $expense->people()->attach($person);
            $expense->save();

            $application->purchases()->save(
                Purchase::factory()->motorVehicle()->make()
            );

            $application->box()->save(
                Box::factory()->make()
            );

            Service::$routeName = 'calculate';

            (new CalculateService([
                'data' => [
                    'application-id' => $application->id,
                ],
            ], false))->run();
        });
    }

    public function consumerJoint()
    {
        return $this->afterCreating(function (Application $application) {
            /** @var \App\Models\Application\Loan $loan */
            $loan = $application->loan()->save(
                Loan::factory()->consumerJoint()->make()
            );

            /** @var \App\Models\Application\Person $primaryPerson */
            $primaryPerson = $application->people()->save(
                Person::factory()->primaryPerson()->make()
            );

            /** @var \App\Models\Application\Part $partPriorityOne */
            $partPriorityOne = $application->parts()->save(
                Part::factory()->individualPriority1()->make()
            );

            $partPriorityOne->parent()->associate($loan);
            $partPriorityOne->child()->associate($primaryPerson);
            $partPriorityOne->save();

            /** @var \App\Models\Application\Person $secondaryPerson */
            $secondaryPerson = $application->people()->save(
                Person::factory()->secondaryPerson()->make()
            );

            /** @var \App\Models\Application\Part $partPriorityTwo */
            $partPriorityTwo = $application->parts()->save(
                Part::factory()->individualPriority2()->make()
            );

            $partPriorityTwo->parent()->associate($loan);
            $partPriorityTwo->child()->associate($secondaryPerson);
            $partPriorityTwo->save();

            /** @var \App\Models\Application\Income $income1 */
            $income1 = $application->incomes()->save(
                Income::factory()->currentPaygEmployment()->make()
            );

            $income1->people()->attach($primaryPerson);
            $income1->save();

            /** @var \App\Models\Application\Income $income2 */
            $income2 = $application->incomes()->save(
                Income::factory()->secondarySuperannuation()->make()
            );

            $income2->people()->attach($primaryPerson);
            $income2->save();

            /** @var \App\Models\Application\Income $income3 */
            $income3 = $application->incomes()->save(
                Income::factory()->currentSelfEmployed()->make()
            );

            $income3->people()->attach($secondaryPerson);
            $income3->save();

            /** @var \App\Models\Application\Income $income4 */
            $income4 = $application->incomes()->save(
                Income::factory()->secondaryAgePension()->make()
            );

            $income4->people()->attach($secondaryPerson);
            $income4->save();

            /** @var \App\Models\Application\Income $income5 */
            $income5 = $application->incomes()->save(
                Income::factory()->secondaryWorkersCompensations()->make()
            );

            $income5->people()->attach($secondaryPerson);
            $income5->save();

            /** @var \App\Models\Application\Asset $asset1 */
            $asset1 = $application->assets()->save(
                Asset::factory()->investmentProperty()->make()
            );

            $asset1->people()->attach($primaryPerson);
            $asset1->save();

            /** @var \App\Models\Application\Asset $asset2 */
            $asset2 = $application->assets()->save(
                Asset::factory()->personalAccount()->make()
            );

            $asset2->people()->attach($primaryPerson);
            $asset2->save();

            /** @var \App\Models\Application\Asset $asset3 */
            $asset3 = $application->assets()->save(
                Asset::factory()->ownerOccupied()->make()
            );

            $asset3->people()->attach($primaryPerson);
            $asset3->save();

            /** @var \App\Models\Application\Liability $liability1 */
            $liability1 = $application->liabilities()->save(
                Liability::factory()->mortgageInvestment()->make()
            );

            $liability1->assets()->attach($asset1);
            $liability1->people()->attach($primaryPerson);
            $liability1->people()->attach($secondaryPerson);
            $liability1->save();

            /** @var \App\Models\Application\Liability $liability2 */
            $liability2 = $application->liabilities()->save(
                Liability::factory()->creditCard()->make()
            );

            $liability2->people()->attach($primaryPerson);
            $liability2->save();

            /** @var \App\Models\Application\Expense $expense1 */
            $expense1 = $application->expenses()->save(
                Expense::factory()->mortgageInvestment()->make()
            );

            $expense1->people()->attach($primaryPerson);
            $expense1->people()->attach($secondaryPerson);
            $expense1->assets()->attach($asset1);
            $expense1->liabilities()->attach($liability1);
            $expense1->save();

            /** @var \App\Models\Application\Expense $expense2 */
            $expense2 = $application->expenses()->save(
                Expense::factory()->creditCard()->make()
            );

            $expense2->people()->attach($primaryPerson);
            $expense2->liabilities()->attach($liability2);
            $expense2->save();

            /** @var \App\Models\Application\Expense $expense3 */
            $expense3 = $application->expenses()->save(
                Expense::factory()->livingExpenses()->make()
            );

            $expense3->people()->attach($primaryPerson);
            $expense3->people()->attach($secondaryPerson);
            $expense3->save();

            /** @var \App\Models\Application\Expense $expense4 */
            $expense4 = $application->expenses()->save(
                Expense::factory()->fuelCard()->make()
            );

            $expense4->people()->attach($primaryPerson);
            $expense4->save();

            $application->purchases()->save(
                Purchase::factory()->motorVehicle()->make()
            );

            $application->box()->save(
                Box::factory()->make()
            );

            Service::$routeName = 'calculate';

            (new CalculateService([
                'data' => [
                    'application-id' => $application->id,
                ],
            ], false))->run();
        });
    }

    public function commercialEntity()
    {
        return $this->afterCreating(function (Application $application) {
            /** @var \App\Models\Application\Loan $loan */
            $loan = $application->loan()->save(
                Loan::factory()->commercialEntity()->make()
            );

            /** @var \App\Models\Application\Business $business1 */
            $business1 = $application->businesses()->save(
                Business::factory()->primaryCompanyBusiness()->make()
            );

            $part1 = $application->parts()->save(
                Part::factory()->individualPriority1()->make()
            );

            $part1->parent()->associate($loan);
            $part1->child()->associate($business1);
            $part1->save();

            /** @var \App\Models\Application\Person $person1 */
            $person1 = $application->people()->save(
                Person::factory()->make()
            );

            $asset1 = $application->assets()->save(
                Asset::factory()->make()
            );
            $asset1->people()->save($person1);
            $asset1->businesses()->save($business1);

            $liability1 = $application->liabilities()->save(
                Liability::factory()->make()
            );
            $liability1->people()->save($person1);
            $liability1->businesses()->save($business1);

            $expense1 = $application->expenses()->save(
                Expense::factory()->make()
            );
            $expense1->people()->save($person1);
            $expense1->businesses()->save($business1);

            $part2 = $application->parts()->save(
                Part::factory()->director()->make()
            );

            $part2->parent()->associate($business1);
            $part2->child()->associate($person1);
            $part2->save();

            /** @var \App\Models\Application\Person $person2 */
            $person2 = $application->people()->save(
                Person::factory()->make()
            );

            $part3 = $application->parts()->save(
                Part::factory()->director()->make()
            );

            $part3->parent()->associate($business1);
            $part3->child()->associate($person2);
            $part3->save();

            /** @var \App\Models\Application\Person $person3 */
            $person3 = $application->people()->save(
                Person::factory()->make()
            );

            $part4 = $application->parts()->save(
                Part::factory()->director()->make()
            );

            $part4->parent()->associate($business1);
            $part4->child()->associate($person3);
            $part4->save();

            /** @var \App\Models\Application\Income $income */
            $income = $application->incomes()->save(
                Income::factory()->currentPaygEmployment()->make()
            );

            $income->businesses()->attach($business1);
            $income->save();

            $application->purchases()->save(
                Purchase::factory()->heavyVehicle()->make()
            );

            $application->box()->save(
                Box::factory()->make()
            );

            Service::$routeName = 'calculate';

            (new CalculateService([
                'data' => [
                    'application-id' => $application->id,
                ],
            ], false))->run();
        });
    }

    public function commercialIndividual()
    {
        return $this->afterCreating(function (Application $application) {
            /** @var \App\Models\Application\Loan $loan */
            $loan = $application->loan()->save(
                Loan::factory()->commercialSoleTrader()->make()
            );

            /** @var \App\Models\Application\Person $person1 */
            $person = $application->people()->save(
                Person::factory()->primaryPerson()->make()
            );

            $part = $application->parts()->save(
                Part::factory()->individualPriority1()->make()
            );

            $part->parent()->associate($loan);
            $part->child()->associate($person);
            $part->save();

            $application->purchases()->save(
                Purchase::factory()->make()
            );

            $application->box()->save(
                Box::factory()->make()
            );

            Service::$routeName = 'calculate';

            (new CalculateService([
                'data' => [
                    'application-id' => $application->id,
                ],
            ], false))->run();
        });
    }

    public function consumerIndividualNbs()
    {
        return $this->afterCreating(function (Application $application) {
            /** @var \App\Models\Application\Loan $loan */
            $loan = $application->loan()->save(
                Loan::factory()->consumerIndividual()->make()
            );

            /** @var \App\Models\Application\Person $primaryPerson */
            $primaryPerson = $application->people()->save(
                Person::factory()->primaryPerson()->make()
            );

            /** @var \App\Models\Application\Part $partPriorityOne */
            $partPriorityOne = $application->parts()->save(
                Part::factory()->individualPriority1()->make()
            );

            $partPriorityOne->parent()->associate($loan);
            $partPriorityOne->child()->associate($primaryPerson);
            $partPriorityOne->save();

            /** @var \App\Models\Application\Person $secondaryPerson */
            $secondaryPerson = $application->people()->save(
                Person::factory()->secondaryPerson()->make()
            );

            /** @var \App\Models\Application\Part $partPriorityTwo */
            $partPriorityTwo = $application->parts()->save(
                Part::factory()->nonBorrowingSpouse()->make([
                    'priority' => 2,
                ])
            );

            $partPriorityTwo->parent()->associate($loan);
            $partPriorityTwo->child()->associate($secondaryPerson);
            $partPriorityTwo->save();

            CalculationEngine::calculateValuesInApplication($application);
        });
    }

    public function commercialPartnership()
    {
        return $this->afterCreating(function (Application $application) {
            /** @var \App\Models\Application\Loan $loan */
            $loan = $application->loan()->save(
                Loan::factory()->commercialPartnership()->make()
            );

            /** @var \App\Models\Application\Business $business1 */
            $business1 = $application->businesses()->save(
                Business::factory()->primaryCompanyBusiness()->make()
            );

            $part1 = $application->parts()->save(
                Part::factory()->individualPriority1()->make()
            );

            $part1->parent()->associate($loan);
            $part1->child()->associate($business1);
            $part1->save();

            /** @var \App\Models\Application\Business $business1 */
            $business2 = $application->businesses()->save(
                Business::factory()->commercialCompany()->make()
            );

            $part2 = $application->parts()->save(
                Part::factory()->individualPriority2()->make()
            );

            $part2->parent()->associate($loan);
            $part2->child()->associate($business2);
            $part2->save();

            /** @var \App\Models\Application\Person $person1 */
            $person1 = $application->people()->save(
                Person::factory()->make()
            );

            $part3 = $application->parts()->save(
                Part::factory()->director()->make()
            );

            $part3->parent()->associate($business1);
            $part3->child()->associate($person1);
            $part3->save();

            Service::$routeName = 'calculate';

            (new CalculateService([
                'data' => [
                    'application-id' => $application->id,
                ],
            ], false))->run();
        });
    }

    public function withFinancialObjectsWithoutRelatedKinds()
    {
        return $this->afterCreating(function (Application $application) {
            /** @var \App\Models\Application\Loan $loan */
            $loan = $application->loan()->save(
                Loan::factory()->consumerIndividual()->make([
                    'kind_id' => null,
                ])
            );

            /** @var \App\Models\Application\Person $person */
            $person = $application->people()->save(
                Person::factory()->primaryPerson()->make()
            );

            $part = $application->parts()->save(
                Part::factory()->individualPriority1()->make()
            );

            $part->parent()->associate($loan);
            $part->child()->associate($person);
            $part->save();

            /** @var \App\Models\Application\Income $income */
            $income = $application->incomes()->save(
                Income::factory()->make([
                    'kind_id' => null,
                    'income_situation' => (string) IncomeSituation::secondary(),
                    'net_monthly_amount' => 654,
                ])
            );

            $income->people()->attach($person);
            $income->save();

            /** @var \App\Models\Application\Asset $asset */
            $asset = $application->assets()->save(
                Asset::factory()->make([
                    'kind_id' => null,
                    'asset_value' => 4321,
                ])
            );

            $asset->people()->attach($person);
            $asset->save();

            /** @var \App\Models\Application\Liability $liability1 */
            $liability = $application->liabilities()->save(
                Liability::factory()->make([
                    'kind_id' => null,
                    'amount_owing' => 65432,
                    'to_be_paid_out' => 'No',
                ])
            );

            $liability->people()->attach($person);
            $liability->save();

            /** @var \App\Models\Application\Expense $expense1 */
            $expense1 = $application->expenses()->save(
                Expense::factory()->make([
                    'kind_id' => null,
                    'payment_frequency' => (string) Frequency::monthly(),
                    'payment_amount' => 1000,
                    'living_food_and_clothing' => 100,
                    'living_transport' => 100,
                    'living_utilities_and_rates' => 100,
                    'living_lifestyle' => 100,
                    'living_tv_and_communications' => 100,
                    'living_child_care_fees' => 100,
                    'living_family_maintenance' => 100,
                    'living_insurance' => 100,
                    'living_education' => 100,
                    'living_other_living_expenses' => 100,
                ])
            );

            $expense1->people()->attach($person);
            $expense1->save();

            /** @var \App\Models\Application\Expense $expense2 */
            $expense2 = $application->expenses()->save(
                Expense::factory()->make([
                    'kind_id' => '11-11',
                    'payment_frequency' => (string) Frequency::fortnightly(),
                    'payment_amount' => 2000,
                ])
            );

            $expense2->people()->attach($person);
            $expense2->liabilities()->attach($liability);
            $expense2->save();

            $application->purchases()->save(
                Purchase::factory()->motorVehicle()->make()
            );

            $application->box()->save(
                Box::factory()->make()
            );

            Service::$routeName = 'calculate';

            (new CalculateService([
                'data' => [
                    'application-id' => $application->id,
                ],
            ], false))->run();
        });
    }

    public function commercialPaygChattelMortgage()
    {
        return $this->afterCreating(function (Application $application) {
            /** @var \App\Models\Application\Loan $loan */
            $loan = $application->loan()->save(
                Loan::factory()->commercialEntity()->make([
                    'kind_id' => Kinds\Loan::individual(),
                ])
            );

            /** @var \App\Models\Application\Person $person */
            $person = $application->people()->save(
                Person::factory()->consumerIndividual()->make()
            );

            $part = $application->parts()->save(
                Part::factory()->consumerIndividual()->make()
            );

            $part->parent()->associate($loan);
            $part->child()->associate($person);
            $part->save();

            Service::$routeName = 'calculate';

            (new CalculateService([
                'data' => [
                    'application-id' => $application->id,
                ],
            ], false))->run();
        });
    }

    public function commercialTrustIndividualTrustee()
    {
        return $this->afterCreating(function (Application $application) {
            /** @var \App\Models\Application\Loan $loan */
            $loan = $application->loan()->save(
                Loan::factory()->commercialTrust()->make()
            );

            /** @var \App\Models\Application\Business $business1 */
            $business1 = $application->businesses()->save(
                Business::factory()->commercialCompany()->make()
            );

            $part1 = $application->parts()->save(
                Part::factory()->individualPriority1()->make()
            );

            $part1->parent()->associate($loan);
            $part1->child()->associate($business1);
            $part1->save();

            /** @var \App\Models\Application\Person $person1 */
            $person1 = $application->people()->save(
                Person::factory()->make()
            );

            $part2 = $application->parts()->save(
                Part::factory()->director()->make()
            );

            $part2->parent()->associate($business1);
            $part2->child()->associate($person1);
            $part2->save();

            /** @var \App\Models\Application\Person $person2 */
            $person2 = $application->people()->save(
                Person::factory()->make()
            );

            $part3 = $application->parts()->save(
                Part::factory()->director()->make()
            );

            $part3->parent()->associate($business1);
            $part3->child()->associate($person2);
            $part3->save();

            /** @var \App\Models\Application\Person $person3 */
            $person3 = $application->people()->save(
                Person::factory()->make()
            );

            $part4 = $application->parts()->save(
                Part::factory()->director()->make()
            );

            $part4->parent()->associate($business1);
            $part4->child()->associate($person3);
            $part4->save();

            /** @var \App\Models\Application\Income $income */
            $income = $application->incomes()->save(
                Income::factory()->currentPaygEmployment()->make()
            );

            $income->businesses()->attach($business1);
            $income->save();

            $application->purchases()->save(
                Purchase::factory()->make()
            );

            Service::$routeName = 'calculate';

            (new CalculateService([
                'data' => [
                    'application-id' => $application->id,
                ],
            ], false))->run();
        });
    }

    public function commercialSoleTrader()
    {
        return $this->afterCreating(function (Application $application) {
            /** @var \App\Models\Application\Loan $loan */
            $loan = $application->loan()->save(
                Loan::factory()->commercialSoleTrader()->make()
            );

            /** @var \App\Models\Application\Person $person */
            $person = $application->people()->save(
                Person::factory()->consumerIndividual()->make()
            );

            $part = $application->parts()->save(
                Part::factory()->consumerIndividual()->make()
            );

            $part->parent()->associate($loan);
            $part->child()->associate($person);
            $part->save();

            Service::$routeName = 'calculate';

            (new CalculateService([
                'data' => [
                    'application-id' => $application->id,
                ],
            ], false))->run();
        });
    }

    public function commercialTrustCompanyTrustee()
    {
        return $this->afterCreating(function (Application $application) {
            /** @var \App\Models\Application\Loan $loan */
            $loan = $application->loan()->save(
                Loan::factory()->commercialTrust()->make()
            );

            /** @var \App\Models\Application\Business $business1 */
            $business1 = $application->businesses()->save(
                Business::factory()->commercialCompany()->make()
            );

            $part1 = $application->parts()->save(
                Part::factory()->individualPriority1()->make()
            );

            $part1->parent()->associate($loan);
            $part1->child()->associate($business1);
            $part1->save();

            /** @var \App\Models\Application\Person $person1 */
            $person1 = $application->people()->save(
                Person::factory()->make()
            );

            $part2 = $application->parts()->save(
                Part::factory()->director()->make()
            );

            $part2->parent()->associate($business1);
            $part2->child()->associate($person1);
            $part2->save();

            /** @var \App\Models\Application\Person $person2 */
            $person2 = $application->people()->save(
                Person::factory()->make()
            );

            $part3 = $application->parts()->save(
                Part::factory()->director()->make()
            );

            $part3->parent()->associate($business1);
            $part3->child()->associate($person2);
            $part3->save();

            /** @var \App\Models\Application\Person $person3 */
            $person3 = $application->people()->save(
                Person::factory()->make()
            );

            $part4 = $application->parts()->save(
                Part::factory()->director()->make()
            );

            $part4->parent()->associate($business1);
            $part4->child()->associate($person3);
            $part4->save();

            /** @var \App\Models\Application\Income $income */
            $income = $application->incomes()->save(
                Income::factory()->currentPaygEmployment()->make()
            );

            $income->businesses()->attach($business1);
            $income->save();

            $application->purchases()->save(
                Purchase::factory()->make()
            );

            Service::$routeName = 'calculate';

            (new CalculateService([
                'data' => [
                    'application-id' => $application->id,
                ],
            ], false))->run();
        });
    }

    public function consumerNonBorrowingSpouse()
    {
        return $this->afterCreating(function (Application $application) {
            /** @var \App\Models\Application\Loan $loan */
            $loan = $application->loan()->save(
                Loan::factory()->consumerJoint()->make()
            );

            /** @var \App\Models\Application\Person $primaryPerson */
            $primaryPerson = $application->people()->save(
                Person::factory()->primaryPerson()->make()
            );

            /** @var \App\Models\Application\Part $partPriorityOne */
            $partPriorityOne = $application->parts()->save(
                Part::factory()->individualPriority1()->make()
            );

            $partPriorityOne->parent()->associate($loan);
            $partPriorityOne->child()->associate($primaryPerson);
            $partPriorityOne->save();

            /** @var \App\Models\Application\Person $secondaryPerson */
            $secondaryPerson = $application->people()->save(
                Person::factory()->secondaryPerson()->make()
            );

            /** @var \App\Models\Application\Part $partPriorityTwo */
            $partPriorityTwo = $application->parts()->save(
                Part::factory()->nonBorrowingSpouse()->make()
            );

            $partPriorityTwo->parent()->associate($loan);
            $partPriorityTwo->child()->associate($secondaryPerson);
            $partPriorityTwo->save();

            /** @var \App\Models\Application\Income $income1 */
            $income1 = $application->incomes()->save(
                Income::factory()->currentPaygEmployment()->make()
            );

            $income1->people()->attach($primaryPerson);
            $income1->save();

            /** @var \App\Models\Application\Income $income2 */
            $income2 = $application->incomes()->save(
                Income::factory()->secondarySuperannuation()->make()
            );

            $income2->people()->attach($primaryPerson);
            $income2->save();

            /** @var \App\Models\Application\Income $income3 */
            $income3 = $application->incomes()->save(
                Income::factory()->currentSelfEmployed()->make()
            );

            $income3->people()->attach($secondaryPerson);
            $income3->save();

            /** @var \App\Models\Application\Income $income4 */
            $income4 = $application->incomes()->save(
                Income::factory()->secondaryAgePension()->make()
            );

            $income4->people()->attach($secondaryPerson);
            $income4->save();

            /** @var \App\Models\Application\Income $income5 */
            $income5 = $application->incomes()->save(
                Income::factory()->secondaryWorkersCompensations()->make()
            );

            $income5->people()->attach($secondaryPerson);
            $income5->save();

            /** @var \App\Models\Application\Asset $asset1 */
            $asset1 = $application->assets()->save(
                Asset::factory()->investmentProperty()->make()
            );

            $asset1->people()->attach($primaryPerson);
            $asset1->save();

            /** @var \App\Models\Application\Asset $asset2 */
            $asset2 = $application->assets()->save(
                Asset::factory()->personalAccount()->make()
            );

            $asset2->people()->attach($primaryPerson);
            $asset2->save();

            /** @var \App\Models\Application\Asset $asset3 */
            $asset3 = $application->assets()->save(
                Asset::factory()->ownerOccupied()->make()
            );

            $asset3->people()->attach($primaryPerson);
            $asset3->save();

            /** @var \App\Models\Application\Liability $liability1 */
            $liability1 = $application->liabilities()->save(
                Liability::factory()->mortgageInvestment()->make()
            );

            $liability1->people()->attach($primaryPerson);
            $liability1->people()->attach($secondaryPerson);
            $liability1->save();

            /** @var \App\Models\Application\Liability $liability2 */
            $liability2 = $application->liabilities()->save(
                Liability::factory()->creditCard()->make()
            );

            $liability2->people()->attach($primaryPerson);
            $liability2->save();

            /** @var \App\Models\Application\Expense $expense1 */
            $expense1 = $application->expenses()->save(
                Expense::factory()->mortgageInvestment()->make()
            );

            $expense1->people()->attach($primaryPerson);
            $expense1->people()->attach($secondaryPerson);
            $expense1->liabilities()->attach($liability1);
            $expense1->save();

            /** @var \App\Models\Application\Expense $expense2 */
            $expense2 = $application->expenses()->save(
                Expense::factory()->creditCard()->make()
            );

            $expense2->people()->attach($primaryPerson);
            $expense2->liabilities()->attach($liability2);
            $expense2->save();

            /** @var \App\Models\Application\Expense $expense3 */
            $expense3 = $application->expenses()->save(
                Expense::factory()->livingExpenses()->make()
            );

            $expense3->people()->attach($primaryPerson);
            $expense3->people()->attach($secondaryPerson);
            $expense3->save();

            /** @var \App\Models\Application\Expense $expense4 */
            $expense4 = $application->expenses()->save(
                Expense::factory()->fuelCard()->make()
            );

            $expense4->people()->attach($primaryPerson);
            $expense4->save();

            $application->purchases()->save(
                Purchase::factory()->motorVehicle()->make()
            );

            $application->box()->save(
                Box::factory()->make()
            );

            Service::$routeName = 'calculate';

            (new CalculateService([
                'data' => [
                    'application-id' => $application->id,
                ],
            ], false))->run();
        });
    }

    public function coPilotApplication(?ReferralHub $hub = null)
    {
        return $this->referred()
            ->for($hub ?: ReferralHub::factory()->supportsCoPilots()->create(), 'referredTo')
            ->commercialEntity()
            ->withCompanyLead([
                'form' => Form::afxCoPilot()->value,
            ]);
    }

    public function withIndividualLead(array $attributes = [])
    {
        return $this->afterCreating(function (Application $application) use ($attributes) {
            $application->lead()->save(
                Lead::factory()->consumerIndividual($attributes)->make()
            );
        });
    }

    public function withCompanyLead(array $attributes = [])
    {
        return $this->afterCreating(function (Application $application) use ($attributes) {
            $application->lead()->save(
                Lead::factory()->commercialCompany($attributes)->make()
            );
        });
    }

    public function withTrustLead(array $attributes = [])
    {
        return $this->afterCreating(function (Application $application) use ($attributes) {
            $application->lead()->save(
                Lead::factory()->commercialTrustIndividualTrustee($attributes)->make()
            );
        });
    }

    public function withPartnershipLead(array $attributes = [])
    {
        return $this->afterCreating(function (Application $application) use ($attributes) {
            $application->lead()->save(
                Lead::factory()->commercialPartnership($attributes)->make()
            );
        });
    }

    public function withCreditPaper(array $attributes = [])
    {
        return $this->afterCreating(function (Application $application) use ($attributes) {
            $application->creditPapers()->save(
                CreditPaper::factory()->make($attributes)
            );
        });
    }

    public function withFinancialLog()
    {
        return $this->afterCreating(function (Application $application) {
            $application->financialLogs()->save(
                FinancialLog::factory()->make()
            );
        });
    }

    public function withReferral(array $attributes = [])
    {
        return $this->afterCreating(function (Application $application) use ($attributes) {
            $application->lead()->save(
                Lead::factory()->tickNFlick()->make($attributes)
            );
        });
    }

    public function withSoleTraderLead(array $attributes = [])
    {
        return $this->afterCreating(function (Application $application) use ($attributes) {
            $application->lead()->save(
                Lead::factory()->commercialSoleTrader($attributes)->make()
            );
        });
    }

    public function withPAYGChattelMortgageLead(array $attributes = [])
    {
        return $this->afterCreating(function (Application $application) use ($attributes) {
            $application->lead()->save(
                Lead::factory()->commercialPAYGChattelMortage($attributes)->make()
            );
        });
    }

    /**
     * Creates an application that will return idempotent amortisation
     * calculations.
     */
    public function amortisation(
        ?CarbonInterface $estimatedSettlementDate = null,
        string $purchaseAmount = '65000.00',
        string $term = '60',
        ?Money $regularRepayment = null,
        bool $isRegularRepaymentAdjusted = false,
    ) {
        return $this
            ->afterCreating(function (Application $application) use (
                $isRegularRepaymentAdjusted,
                $estimatedSettlementDate,
                $term,
                $purchaseAmount,
                $regularRepayment,
            ) {
                $application->update([
                    'settlement_date' => $estimatedSettlementDate ?: Date::today(),
                ]);

                $application->loan()->save(Loan::factory()->create([
                    'product_type' => ProductType::ChattelMortgageSSA,
                    'finance_for_business_purposes' => YesNo::Yes->value,
                    'is_gst_exempt' => false,
                    'is_car_loan' => false,
                    'lct_applies' => false,
                    'is_fuel_efficient' => false,
                    'gst_free_amount' => new Money(),
                    'actual_payment_terms' => PaymentTerm::inArrears()->value,
                    'actual_term_payments' => $term,
                    'actual_payment_frequency' => Frequency::monthly()->value,
                    'actual_customer_rate' => 8.54,
                    'actual_base_rate' => 8.54,
                    'balloon_method' => FinancialMethod::Dollar,
                    'actual_balloon' => 10_000,
                    'balloon_percentage' => 0,
                    'actual_broker_fee' => '0.00',
                    'origination_fee_financed' => false,
                    'actual_bank_fees' => '0.00',
                    'bank_fees_financed' => false,
                    'actual_risk_fee' => '0.00',
                    'risk_fee_financed' => false,
                    'actual_ppsr_fee' => '0.00',
                    'ppsr_fee_financed' => false,
                    'actual_other_bank_fees' => '0.00',
                    'other_bank_fees_financed' => false,
                    'actual_account_fee' => '0.00',
                    'actual_lender_rebate' => '0.00',
                    'itc_applies' => false,
                    'regular_repayment' => $regularRepayment ?: Money::make(0),
                    'is_regular_repayment_adjusted' => $isRegularRepaymentAdjusted,
                    'personal_loan_reason' => '',
                    'actual_broker_commission_inc_gst' => 2200,
                    'brokerage_percentage' => 0,
                    'brokerage_method' => FinancialMethod::Dollar,
                    'brokerage_gst_method' => GstMethod::IncGst,
                ]));

                $application->purchases()->save(Purchase::create([
                    'purchase_price' => $purchaseAmount,
                    'cash_deposit' => 0,
                    'trade_in_amount' => 0,
                    'payout_amount' => 0,
                ]));
            });
    }

    /**
     * Creates an application that will return idempotent balanced
     * amortisation calculations.
     */
    public function balancedAmortisation()
    {
        return $this
            ->afterCreating(function (Application $application) {
                $application->update([
                    'settlement_date' => Date::today(),
                ]);

                $application->loan()->save(Loan::factory()->create([
                    'product_type' => ProductType::ChattelMortgageSSA,
                    'is_gst_exempt' => false,
                    'is_car_loan' => false,
                    'lct_applies' => false,
                    'is_fuel_efficient' => false,
                    'gst_free_amount' => new Money(),
                    'actual_payment_terms' => PaymentTerm::inArrears()->value,
                    'actual_term_payments' => 60,
                    'actual_payment_frequency' => Frequency::monthly()->value,
                    'actual_customer_rate' => 8.54,
                    'actual_base_rate' => 8.54,
                    'balloon_method' => FinancialMethod::Dollar,
                    'actual_balloon' => 10_000,
                    'balloon_percentage' => 0,
                    'actual_broker_fee' => '0.00',
                    'origination_fee_financed' => false,
                    'actual_bank_fees' => '0.00',
                    'bank_fees_financed' => false,
                    'actual_risk_fee' => '0.00',
                    'risk_fee_financed' => false,
                    'actual_ppsr_fee' => '0.00',
                    'ppsr_fee_financed' => false,
                    'actual_other_bank_fees' => '0.00',
                    'other_bank_fees_financed' => false,
                    'actual_account_fee' => '0.00',
                    'actual_lender_rebate' => '0.00',
                    'itc_applies' => false,
                    'is_regular_repayment_adjusted' => false,
                    'personal_loan_reason' => '',
                    'actual_broker_commission_inc_gst' => 2200,
                    'brokerage_percentage' => 0,
                    'brokerage_method' => FinancialMethod::Dollar,
                    'brokerage_gst_method' => GstMethod::IncGst,
                ]));

                $application->loan->scheduledPayments()->saveMany([
                    ScheduledPayment::factory()->create([
                        'period' => 1,
                        'date' => Date::today(),
                        'payment_amount' => new Money('2000.00'),
                        'plus_regular_payment' => false,
                    ]),
                    ScheduledPayment::factory()->create([
                        'period' => 25,
                        'date' => Date::today()->addMonths(25),
                        'payment_amount' => new Money('2000.00'),
                        'plus_regular_payment' => false,
                    ]),
                    ScheduledPayment::factory()->create([
                        'period' => 36,
                        'date' => Date::today()->addMonths(36),
                        'payment_amount' => new Money('1500.00'),
                        'plus_regular_payment' => false,
                    ]),
                ]);

                $application->purchases()->save(Purchase::create([
                    'purchase_price' => 65000.00,
                    'cash_deposit' => 0,
                    'trade_in_amount' => 0,
                    'payout_amount' => 0,
                ]));
            });
    }
}
