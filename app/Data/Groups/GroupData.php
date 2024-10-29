<?php

declare(strict_types=1);

namespace App\Data\Groups;

use App\Data\Data;
use App\Data\LenderData;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use Illuminate\Support\Facades\Storage;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class GroupData extends Data
{
    use ResolvesOpenApiSchema;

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
        #[DataCollectionOf(LenderData::class)]
        public readonly DataCollection $topSixLenders,
        public readonly ?GroupWidgetData $widget,
        public readonly bool $canUseEquifax,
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
            self::getLendersOrdered($group->settings->lenders->topSix),
            $group->settings->widget,
            $group->settings->canUseEquifax,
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

    /** @return \Spatie\LaravelData\DataCollection<\App\Data\LenderData> */
    private static function getLendersOrdered(array $ids)
    {
        return LenderData::collection(
            // We preserve the database ordering of the lenders as we want an ordered array
            Lender::find($ids)->sortBy(function (Lender $lender) use ($ids) {
                return array_search($lender->getKey(), $ids);
            })->values()
        );
    }
}
