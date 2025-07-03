<?php

declare(strict_types=1);

namespace App\Data\Groups;

use App\Data\Data;
use App\Enums\Crm;
use App\Enums\Platform;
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
            $group->id,
            $group->name,
            $group->slug,
            $group->group_type,
            (bool) ($group->can_own_applications),
            $group->parent_id,
            $group->organisation_id,
            $group->settings->theme->primaryColour,
            $group->settings->theme->secondaryColour,
            $group->settings->theme->tertiaryColour,
            $group->settings->theme->sidebarColour,
            $group->settings->theme->sidebarTextColour,
            self::getLogoUrl($group->settings->theme->logoPath),
            $group->settings->lenders->topSix,
            $group->settings->widget,
            $group->crm,
            $group->settings->canSubmitCoPilot,
            filled($group->referralHub),
            $group->settings->canUseEquifax,
            $group->settings->showBrokerAcknowledgement,
            PlatformDomain::firstWhere('group_id', $group->id)?->platform->isIntroducer() ?: false,
            $group->account_name,
            $group->bsb_number,
            $group->account_number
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
