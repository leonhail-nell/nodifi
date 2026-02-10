<?php

declare(strict_types=1);

namespace App\Crm\Actions;

use App\Actions\Concerns\MocksAction;
use App\Actions\Group\GenerateAvailableGroupSlug;
use App\Crm\Enums\IntroducerAgreementType;
use App\Enums\Platform;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use Illuminate\Support\Str;

class ConfigurePartnerPortal
{
    use MocksAction;

    public function __construct(
        private GenerateAvailableGroupSlug $generateSlug,
    ) {}

    public function __invoke(
        Individual|Organisation $entity,
    ): void {
        $introducerGroup = match (true) {
            $entity instanceof Individual => $entity->sole_trader_introducer_group,
            $entity instanceof Organisation => $entity->introducerGroup,
        };

        // Only partner portals can be configured via this action.
        if (filled($introducerGroup) && ! $introducerGroup->usesPartnerPortal()) {
            return;
        }

        // Individuals who are not sole traders cannot have an introduer
        // group. So if there is one, we disable it.
        if ($entity instanceof Individual && ! $entity->is_sole_trader) {
            if (filled($introducerGroup)) {
                $this->disablePartnerPortal($introducerGroup);
            }

            return;
        }

        match ($entity->introducer_agreement_type) {
            // Disable the partner portal as this CRM entity has no
            // introducer agreement.
            IntroducerAgreementType::None => match (true) {
                $introducerGroup?->usesPartnerPortal() => $this->disablePartnerPortal($introducerGroup),
                default => null,
            },
            // Create or enable the partner portal as this CRM entity has an
            // agreement which allows one.
            IntroducerAgreementType::PrivatePaid,
            IntroducerAgreementType::PrivateUnpaid => match (true) {
                is_null($introducerGroup) => $this->createPartnerPortal($entity),
                $introducerGroup->usesPartnerPortal() => $this->enablePartnerPortal($introducerGroup),
                default => null,
            },
            // For other agreement types (i.e. AFX) we should do nothing.
            default => null,
        };
    }

    private function enablePartnerPortal(Group $introducerGroup): void
    {
        $introducerGroup->update([
            'active' => true,
        ]);
    }

    private function disablePartnerPortal(Group $introducerGroup): void
    {
        $introducerGroup->update([
            'active' => false,
        ]);
    }

    private function createPartnerPortal(Organisation|Individual $entity): void
    {
        $group = $entity->owningBrokerGroup->partners()->forceCreate([
            'platform' => Platform::IntroducerPortal,
            'name' => $entity->display_name,
            'active' => true,
            'crm' => null,
            'slug' => $this->generateSlug->__invoke(
                groupId: null,
                desiredSlug: Str::slug(sprintf(
                    'Introducer %s for %s',
                    $entity->display_name,
                    $entity->owningBrokerGroup->name,
                )),
            ),
        ]);

        if ($entity instanceof Organisation) {
            $entity->introducerGroup()->associate($group)->save();
        }
    }
}
