<?php

declare(strict_types=1);

namespace App\Crm\Deals\Actions;

use App\Actions\Applications\CreateApplication;
use App\Calculators\FinancialScorecards\Actions\CreateEntityScorecard;
use App\Crm\Actions\CreateCrmEntitiesForReferralHub;
use App\Crm\Actions\SaveBusinessFromOrganisation;
use App\Crm\Actions\SavePersonFromIndividual;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ProductType;
use App\Enums\Leads\Purpose;
use App\Enums\Leads\Source;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\PartTree\Enums\CyclicDependencyStrategy;
use App\Nodifi\Support\PartTree\PartGroup;
use App\Nodifi\Support\PartTree\PartTree;
use App\User;
use Illuminate\Support\Str;
use Mews\Purifier\Facades\Purifier;

final readonly class CreateDeal
{
    public function __construct(
        private CreateApplication $createApplication,
        private SaveBusinessFromOrganisation $saveBusiness,
        private SavePersonFromIndividual $savePerson,
        protected CreateEntityScorecard $createScorecard,
        private CreateCrmEntitiesForReferralHub $createCrmEntitiesForReferralHub,
    ) {}

    public function __invoke(
        User $assignTo,
        ApplicationFormType $applicationType,
        ?ProductType $productType,
        Individual|Organisation $applicant,
        ?Source $leadSource = null,
        ?Money $leadAmount = null,
        ?Purpose $leadPurpose = null,
        ?Group $introducerGroup = null,
        ?User $introducerUser = null,
        ?User $introducerSupportUser = null,
        ?string $leadNotes = null,
    ): Application {
        // Create the application using the existing action
        $application = $this->createApplication->__invoke(
            applicationType: $applicationType,
            group: $assignTo->defaultGroupOrFail(),
            user: $assignTo,
            productType: $productType,
        );

        $application->forceFill([
            'referred_by_id' => $introducerUser?->id,
            'referred_by_support_id' => $introducerSupportUser?->id,
        ])->save();

        // Associate the CRM entity with the application
        $this->associateCrmEntity(
            application: $application,
            applicationType: $applicationType,
            applicant: $applicant,
        );

        // Create or update the lead information
        $this->createOrUpdateLead(
            application: $application,
            source: $leadSource,
            amount: $leadAmount,
            purpose: $leadPurpose,
            introducerGroup: $introducerGroup,
            introducerUser: $introducerUser,
            notes: $leadNotes,
            assignTo: $assignTo
        );

        // Save lead notes as a broker note on the deal
        if (filled($leadNotes)) {
            $application->brokerNotes()->forceCreate([
                'html_content' => Str::squish(Purifier::clean($leadNotes)),
                'subject' => 'Deal creation notes',
                'created_by_id' => $assignTo->id,
                'updated_by_id' => $assignTo->id,
            ]);
        }

        return $application;
    }

    private function associateCrmEntity(
        Application $application,
        ApplicationFormType $applicationType,
        Individual|Organisation $applicant,
    ): void {
        match (true) {
            $applicationType === ApplicationFormType::Individual && $applicant instanceof Individual => $this->linkIndividualApplicant($application, $applicant),
            $applicationType === ApplicationFormType::Business && $applicant instanceof Organisation => $this->linkBusinessApplicant($application, $applicant),
            $applicationType === ApplicationFormType::Commercial => $this->linkCommercialApplicant($application, $applicant),
            default => null,
        };
    }

    private function linkIndividualApplicant(
        Application $application,
        Individual $individual,
    ): void {
        $applicant = $application->primaryApplicant();

        if (filled($applicant)) {
            $this->savePerson->__invoke(
                individual: $individual,
                application: $application,
                person: $applicant,
            );
        }
    }

    private function linkBusinessApplicant(
        Application $application,
        Organisation $organisation,
    ): void {
        $applicant = $application->primaryBusiness();

        if (filled($applicant)) {
            $this->saveBusiness->__invoke(
                organisation: $organisation,
                application: $application,
                business: $applicant,
            );
        }

        $this->hydrateBusinessStructure($application);
    }

    private function linkCommercialApplicant(
        Application $application,
        Individual|Organisation $entity,
    ): void {
        if ($entity instanceof Organisation) {
            $business = $this->saveBusiness->__invoke(
                organisation: $entity,
                application: $application,
            );

            AddApplicationPart::make($application)
                ->add($business)
                ->toLoan()
                ->asPrimaryApplicant()
                ->save();

            $this->hydrateBusinessStructure($application);

            return;
        }

        $person = $this->savePerson->__invoke(
            individual: $entity,
            application: $application,
        );

        AddApplicationPart::make($application)
            ->add($person)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        // A person only requires a scorecard if they are the root entitiy
        // of a commercial application.
        $this->createScorecard->__invoke($person);
    }

    private function createOrUpdateLead(
        Application $application,
        ?Source $source,
        ?Money $amount,
        ?Purpose $purpose,
        ?Group $introducerGroup,
        ?User $introducerUser,
        ?string $notes,
        ?User $assignTo,
    ): void {
        $leadData = [
            'source' => $source,
            'purchase_1_purchase_price' => $amount?->toInteger(),
            'purpose' => $purpose,
            'notes' => filled($notes) ? Str::squish(Purifier::clean($notes)) : null,
            'expanded' => true,
            'loan_type' => filled($purpose)
                ? ($purpose === Purpose::Unsecured ? LoanType::unsecured()->value : LoanType::assetFinance()->value)
                : null,
        ];

        $isIntroducerReferral = in_array($source, [Source::ReferralPrivateIntroducer, Source::ReferralAssetFinanceExchange]);

        if ($isIntroducerReferral && filled($introducerGroup)) {
            $brokerGroup = $application->groupOrFail();

            if ($source === Source::ReferralAssetFinanceExchange && filled($introducerUser) && filled($brokerGroup->referralHub)) {
                $this->createCrmEntitiesForReferralHub->__invoke(
                    referrer: $introducerUser,
                    referralHub: $brokerGroup->referralHub,
                    owner: $assignTo
                );

                $introducerGroup->refresh();
                $introducerUser->refresh();
            }

            $organisation = $introducerGroup->introducerOrganisationForBrokerGroup($brokerGroup);
            $individual = $introducerUser?->introducerIndividualForBrokerGroup($brokerGroup);

            $leadData['introducer_business_name'] = $organisation?->display_name
                ?: $individual?->display_name
                ?: $introducerGroup->name;
            $leadData['introducer_business_abn'] = $organisation?->abn
                ?: $individual?->abn
                ?: $introducerGroup->abn;

            if (filled($introducerUser)) {
                $leadData['introducer_first_name'] = $individual?->first_name ?: $introducerUser->first_name;
                $leadData['introducer_last_name'] = $individual?->last_name ?: $introducerUser->last_name;
                $leadData['introducer_email'] = $introducerUser->userSetting?->introducer_email ?: $introducerUser->email;
                $leadData['introducer_phone'] = $introducerUser->userSetting?->introducer_phone?->value() ?: $introducerUser->phone;
            }
        }

        $application
            ->leads()
            ->updateOrCreate([], $leadData);
    }

    private function hydrateBusinessStructure(Application $application): void
    {
        $applicationEntity = $application->primaryBusiness();

        $crmEntity = $applicationEntity?->organisation;

        if (is_null($crmEntity)) {
            return;
        }

        $crmTree = PartTree::make($crmEntity)
            ->withCyclicDependencyStrategy(CyclicDependencyStrategy::Stop)
            ->withTraversalOfParts(PartGroup::entityStructure());

        /** @var \Illuminate\Support\Collection<array-key, \App\Models\Application\Business|\App\Models\Application\Person> */
        $entities = collect();

        $crmTree->mapAndReduce(
            mapFn: function (Part $part) use ($application, $crmEntity, $applicationEntity, &$entities) {
                $child = $part->child;

                // The cyclic dependency strategy includes the root node when
                // we circle back to it. So, if we encounter it, we should
                // simply omit it.
                if ($child?->id === $crmEntity->id) {
                    return null;
                }

                $existing = $entities
                    ->first(fn ($entity) => ($entity->getAttribute('individual_id') ?: $entity->getAttribute('organisation_id')) === $child?->id);

                $created = match (true) {
                    // We only want to create each entity once, even if
                    // they appear in the tree multiple times.
                    filled($existing) => $existing,
                    $child instanceof Individual => $this->savePerson->__invoke(
                        individual: $child,
                        application: $application,
                    ),
                    $child instanceof Organisation => $this->saveBusiness->__invoke(
                        organisation: $child,
                        application: $application,
                    ),
                    default => null,
                };

                $entities = $entities
                    ->concat([$created])
                    ->unique->id
                    ->filter()
                    ->values();

                if ($part->parent_partable_id === $crmEntity->id) {
                    AddApplicationPart::make($application)
                        ->add($created)
                        ->to($applicationEntity)
                        ->as(Kinds\Part::from($part->kind_id ?: ''))
                        ->withPriority($part->priority)
                        ->save();
                }

                return $created;
            },
            reduceFn: function (Person|Business|null $parent, Person|Business|null $child, Part $part) use ($application) {
                if (filled($parent) && filled($child)) {
                    AddApplicationPart::make($application)
                        ->add($child)
                        ->to($parent)
                        ->as(Kinds\Part::from($part->kind_id ?: ''))
                        ->withPriority($part->priority)
                        ->skipEnsureParentIsInPartTree()
                        ->save();
                }

                return $parent;
            },
        );
    }
}
