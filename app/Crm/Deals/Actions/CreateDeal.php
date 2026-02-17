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
        ?Individual $primaryContact,
        ?Source $leadSource,
        ?Money $leadAmount,
        ?Purpose $leadPurpose,
        ?Organisation $introducerOrganisation,
        ?User $introducerContact,
        ?string $leadNotes,
    ): Application {
        // Create the application using the existing action
        $application = $this->createApplication->__invoke(
            applicationType: $applicationType,
            group: $assignTo->defaultGroupOrFail(),
            user: $assignTo,
            productType: $productType,
        );

        // Set the referral user if an introducer contact was provided
        if (filled($introducerContact)) {
            $application->forceFill(['referred_by_id' => $introducerContact->id])->save();
        }

        // Associate the CRM entity with the application
        $this->associateCrmEntity(
            application: $application,
            applicationType: $applicationType,
            applicant: $applicant,
            primaryContact: $primaryContact,
        );

        // Create or update the lead information
        $this->createOrUpdateLead(
            application: $application,
            source: $leadSource,
            amount: $leadAmount,
            purpose: $leadPurpose,
            introducerOrganisation: $introducerOrganisation,
            introducerContact: $introducerContact,
            notes: $leadNotes,
        );

        return $application->refresh();
    }

    private function associateCrmEntity(
        Application $application,
        ApplicationFormType $applicationType,
        Individual|Organisation $applicant,
        ?Individual $primaryContact,
    ): void {
        match (true) {
            $applicationType === ApplicationFormType::Individual && $applicant instanceof Individual => $this->linkIndividualApplicant($application, $applicant),
            $applicationType === ApplicationFormType::Business && $applicant instanceof Organisation => $this->linkBusinessApplicant($application, $applicant, $primaryContact),
            $applicationType === ApplicationFormType::Commercial => $this->linkCommercialApplicant($application, $applicant, $primaryContact),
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
        ?Individual $primaryContact,
    ): void {
        $business = $application->businesses()->first();
        $business?->update($this->businessDataFromOrganisation($applicant));

        if (filled($primaryContact) && filled($business)) {
            $person = Person::create(array_merge(
                ['kind_id' => Kinds\Person::individual()],
                $this->personDataFromIndividual($primaryContact),
            ));

            AddApplicationPart::make($application)
                ->add($person)
                ->to($business)
                ->as(Kinds\Part::applicant())
                ->save();
        }
    }

    private function linkCommercialApplicant(
        Application $application,
        Individual|Organisation $applicant,
        ?Individual $primaryContact,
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

            if (filled($primaryContact)) {
                $person = Person::create(array_merge(
                    ['kind_id' => Kinds\Person::individual()],
                    $this->personDataFromIndividual($primaryContact),
                ));

                AddApplicationPart::make($application)
                    ->add($person)
                    ->to($business)
                    ->as(Kinds\Part::applicant())
                    ->save();
            }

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
        ?Organisation $introducerOrganisation,
        ?User $introducerContact,
        ?string $notes,
    ): void {
        $leadData = [
            'source' => $source,
            'purchase_1_purchase_price' => $amount?->toInteger(),
            'purpose' => $purpose,
            'notes' => filled($notes) ? Str::squish(Purifier::clean($notes)) : null,
            'expanded' => true,
        ];

        // If source is ReferralPrivateIntroducer, add introducer information
        if ($source === Source::ReferralPrivateIntroducer && filled($introducerOrganisation)) {
            $leadData['introducer_business_name'] = $introducerOrganisation->display_name;
            $leadData['introducer_business_abn'] = $introducerOrganisation->abn;

            if (filled($introducerContact)) {
                $leadData['introducer_first_name'] = $introducerContact->first_name;
                $leadData['introducer_last_name'] = $introducerContact->last_name;
                $leadData['introducer_email'] = $introducerContact->userSetting?->introducer_email ?: $introducerContact->email;
                $leadData['introducer_phone'] = $introducerContact->userSetting?->introducer_phone ?: $introducerContact->phone;
            }
        }

        $application->leads()->updateOrCreate([], $leadData);
    }
}
