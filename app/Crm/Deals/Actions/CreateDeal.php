<?php

declare(strict_types=1);

namespace App\Crm\Deals\Actions;

use App\Actions\Applications\CreateApplication;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ProductType;
use App\Enums\Leads\Purpose;
use App\Enums\Leads\Source;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\User;
use Illuminate\Support\Str;
use Mews\Purifier\Facades\Purifier;

final readonly class CreateDeal
{
    public function __construct(
        private CreateApplication $createApplication,
    ) {}

    public function __invoke(
        User $assignTo,
        ApplicationFormType $applicationType,
        ?ProductType $productType,
        Individual|Organisation $applicant,
        ?Source $leadSource,
        ?Money $leadAmount,
        ?Purpose $leadPurpose,
        ?Group $introducerGroup,
        ?User $introducerUser,
        ?User $introducerSupportUser,
        ?string $leadNotes,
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
        );

        return $application->refresh();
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
        Individual $applicant,
    ): void {
        $application->primaryApplicant()
            ?->update($this->personDataFromIndividual($applicant));
    }

    private function linkBusinessApplicant(
        Application $application,
        Organisation $applicant,
    ): void {
        $business = $application->businesses()->first();
        $business?->update($this->businessDataFromOrganisation($applicant));
    }

    private function linkCommercialApplicant(
        Application $application,
        Individual|Organisation $applicant,
    ): void {
        if ($applicant instanceof Organisation) {
            $business = Business::create(array_merge(
                ['kind_id' => Kinds\Business::company()],
                $this->businessDataFromOrganisation($applicant),
            ));

            AddApplicationPart::make($application)
                ->add($business)
                ->toLoan()
                ->asPrimaryApplicant()
                ->save();

            return;
        }

        $person = Person::create(array_merge(
            ['kind_id' => Kinds\Person::individual()],
            $this->personDataFromIndividual($applicant),
        ));

        AddApplicationPart::make($application)
            ->add($person)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();
    }

    /**
     * @return array<string, mixed>
     */
    private function personDataFromIndividual(Individual $individual): array
    {
        return [
            'individual_id' => $individual->id,
            'first_name' => $individual->first_name,
            'middle_name' => $individual->middle_name,
            'last_name' => $individual->last_name,
            'email' => $individual->email,
            'mobile_phone' => $individual->phone?->value(),
            'date_of_birth' => $individual->date_of_birth,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function businessDataFromOrganisation(Organisation $organisation): array
    {
        return [
            'organisation_id' => $organisation->id,
            'kind_id' => $organisation->kind_id,
            'business_legal_name' => $organisation->legal_name,
            'registered_business_name' => $organisation->business_name,
            'abn_number' => $organisation->abn,
            'acn_number' => $organisation->acn,
            'trust_type' => $organisation->trust_type,
        ];
    }

    private function createOrUpdateLead(
        Application $application,
        ?Source $source,
        ?Money $amount,
        ?Purpose $purpose,
        ?Group $introducerGroup,
        ?User $introducerUser,
        ?string $notes,
    ): void {
        $leadData = [
            'source' => $source,
            'purchase_1_purchase_price' => $amount?->toInteger(),
            'purpose' => $purpose,
            'notes' => filled($notes) ? Str::squish(Purifier::clean($notes)) : null,
            'expanded' => true,
        ];

        // Add referral information to the lead for private introducers.
        if ($source === Source::ReferralPrivateIntroducer && filled($introducerGroup)) {
            $organisation = $introducerGroup
                ->introducerOrganisations
                ->first(fn ($organisation) => $organisation->owning_broker_group_id === $application->group_id);

            $individual = $introducerUser
                ?->individuals
                ->first(fn ($individual) => $individual->owning_broker_group_id === $application->group_id);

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
                $leadData['introducer_phone'] = $introducerUser->userSetting?->introducer_phone ?: $introducerUser->phone;
            }
        }

        $application
            ->leads()
            ->updateOrCreate([], $leadData);
    }
}
