<?php

declare(strict_types=1);

namespace App\Data\Groups;

use App\Data\Data;
use App\Enums\Crm;
use App\Models\Application\Group;
use App\Models\Application\PlatformDomain;
use Illuminate\Support\Facades\Storage;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class GroupData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $slug,
        #[MapInputName('group_type')]
        public readonly ?string $groupType,
        #[MapInputName('can_own_applications')]
        public readonly bool $canOwnApplications,
        #[MapInputName('parent_id')]
        public readonly ?string $parentId,
        #[MapInputName('organisation_id')]
        public readonly ?string $organisationId,
        public readonly ?string $primaryColour,
        public readonly ?string $secondaryColour,
        public readonly ?string $tertiaryColour,
        public readonly ?string $sidebarColour,
        public readonly ?string $sidebarTextColour,
        public readonly ?string $logoUrl,
        /** @var array<string> */
        public readonly array $topSixLenders,
        public readonly ?GroupWidgetData $widget,
        public readonly ?Crm $crm,
        public readonly bool $isStandalone,
        public readonly bool $canSubmitCoPilot,
        public readonly bool $isHubOwner,
        public readonly bool $canUseEquifax,
        public readonly bool $showBrokerAcknowledgement,
        public readonly bool $hasIntroducerPlatform,
        public readonly ?string $accountName = '',
        public readonly ?string $bsbNumber = '',
        public readonly ?string $accountNumber = '',
    ) {}

    public static function fromGroup(Group $group): GroupData
    {
        return new self(
            id: $group->id,
            name: $group->name,
            slug: $group->slug ?: '',
            groupType: $group->group_type,
            canOwnApplications: (bool) ($group->can_own_applications),
            parentId: $group->parent_id,
            organisationId: $group->organisation_id,
            primaryColour: $group->settings->theme->primaryColour,
            secondaryColour: $group->settings->theme->secondaryColour,
            tertiaryColour: $group->settings->theme->tertiaryColour,
            sidebarColour: $group->settings->theme->sidebarColour,
            sidebarTextColour: $group->settings->theme->sidebarTextColour,
            logoUrl: self::getLogoUrl($group->settings->theme->logoPath),
            topSixLenders: $group->settings->lenders->topSix,
            widget: $group->settings->widget,
            crm: $group->crm,
            isStandalone: $group->usesOriginationPlatform(),
            canSubmitCoPilot: $group->settings->canSubmitCoPilot,
            isHubOwner: filled($group->referralHub),
            canUseEquifax: $group->isEquifaxEnabled(),
            showBrokerAcknowledgement: $group->settings->showBrokerAcknowledgement,
            hasIntroducerPlatform: PlatformDomain::firstWhere('group_id', $group->id)?->platform->isIntroducer() ?: false,
            accountName: $group->account_name,
            bsbNumber: $group->bsb_number,
            accountNumber: $group->account_number
        );
    }

    private static function getLogoUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Storage::url($path);
    }
}
