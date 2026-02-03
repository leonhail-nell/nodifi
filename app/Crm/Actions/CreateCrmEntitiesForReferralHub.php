<?php

declare(strict_types=1);

namespace App\Crm\Actions;

use App\Crm\Enums\IntroducerAgreementType;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Facades\Log;

final readonly class CreateCrmEntitiesForReferralHub
{
    public function __invoke(
        User $referrer,
        ReferralHub $referralHub,
    ): void {
        $introducerGroup = $referrer->defaultGroupOrFail();
        $brokerGroup = $referralHub->group;

        // This action only creates CRM entities for broker groups that use
        // the internal CRM, and have been referred to via the AFX
        // referral hub.
        if (! $brokerGroup->can_access_new_crm || ! $introducerGroup->usesAfx()) {
            return;
        }

        $organisation = $this->createOrganisation(
            introducer: $referrer,
            introducerGroup: $introducerGroup,
            brokerGroup: $brokerGroup,
        );

        if (filled($organisation)) {
            $this->createIndividual(
                introducer: $referrer,
                organisation: $organisation,
            );
        }
    }

    private function createOrganisation(
        User $introducer,
        Group $introducerGroup,
        Group $brokerGroup,
    ): ?Organisation {
        // If an organisation already exists for this introducer group we
        // do nothing.
        if ($introducerOrganisation = $introducerGroup
            ->introducerOrganisations
            ->first(fn ($organisation) => $organisation->owning_broker_group_id === $brokerGroup->id)
        ) {
            return $introducerOrganisation;
        }

        // If an organisation with the same ABN exists that is already linked
        // to another introducer group, we do nothing and log a warning.
        if (filled(($existingOrganisation = $brokerGroup
            ->organisations
            ->filter(fn ($organisation) => $organisation->abn === $introducerGroup->abn)
            ->first())?->introducer_group_id
        )) {
            Log::warning('Cannot create organisation for introducer in the broker group CRM as one with this ABN already exists.', [
                'brokerGroupId' => $brokerGroup->id,
                'introducerGroupId' => $introducerGroup->id,
                'organisationId' => $existingOrganisation->id,
            ]);

            return null;
        }

        // If the organisation already exists and represents this introducer
        // group, we simply update it to ensure it is an AFX referrer.
        // Otherwise, we create a new one.
        return filled($existingOrganisation)
            ? tap($existingOrganisation)->update([
                'introducer_group_id' => $introducerGroup->id,
                'introducer_agreement_type' => IntroducerAgreementType::AFX,
            ])
            : Organisation::create([
                'owning_broker_group_id' => $brokerGroup->id,
                'introducer_group_id' => $introducerGroup->id,
                'introducer_agreement_type' => IntroducerAgreementType::AFX,
                'kind_id' => Kinds\Business::company(),
                'abn' => $introducerGroup->abn,
                'acn' => null,
                'legal_name' => $introducerGroup->legal_name,
                'business_name' => $introducerGroup->name,
                'phone' => filled($introducerGroup->phone) && ($phone = AustralianPhoneNumber::make($introducerGroup->phone))->isValid()
                    ? $phone
                    : null,
                'introducer_primary_email' => $introducerGroup->email,
                'introducer_secondary_email' => $introducer->email,
                'introducer_bank_account_name' => $introducerGroup->account_name,
                'introducer_bank_account_bsb' => $introducerGroup->bsb_number,
                'introducer_bank_account_number' => $introducerGroup->account_number,
            ]);
    }

    private function createIndividual(
        User $introducer,
        Organisation $organisation,
    ): void {
        // Don't create an individual if one already exists in this
        // broker group.
        if ($introducer
            ->individuals
            ->contains(fn ($individual) => $individual->owning_broker_group_id === $organisation->owning_broker_group_id)
        ) {
            return;
        }

        $introducer->individuals()->attach(Individual::create([
            'owning_broker_group_id' => $organisation->owning_broker_group_id,
            'first_name' => $introducer->first_name,
            'last_name' => $introducer->last_name,
            'preferred_name' => $introducer->preferred_name,
            'phone' => filled($introducer->phone) && ($phone = AustralianPhoneNumber::make($introducer->phone))->isValid()
                ? $phone
                : null,
            'email' => $introducer->email,
            'is_sole_tarder' => false,
        ]));
    }
}
