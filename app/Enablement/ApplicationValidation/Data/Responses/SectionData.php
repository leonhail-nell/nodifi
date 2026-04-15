<?php

declare(strict_types=1);

namespace App\Enablement\ApplicationValidation\Data\Responses;

use App\Data\Data;
use App\Enablement\ApplicationValidation\Support\ValidationGroups;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SectionData extends Data
{
    public function __construct(
        public string $title,
        /** @var string[] $requiredData */
        public array $requiredData,
        /** @var MessageData[] $messages */
        public array $messages,
        /** @var SectionData[] $sections */
        public array $sections = [],
    ) {}

    /**
     * @param  Collection<array-key, ValidationGroups>  $groups
     */
    public static function fromPrimaryGroups(
        Collection $groups,
    ): self {
        return self::fromMessages(
            $groups->first()?->primaryGroup() ?: '',
            $groups->reject->hasSecondaryGroup(),
        )->withSections($groups
            ->filter->hasSecondaryGroup()
            ->groupBy->secondaryGroup()
            ->map(self::fromSecondaryGroups(...))
            ->values()
        );
    }

    /**
     * @param  Collection<array-key, ValidationGroups>  $groups
     */
    private static function fromSecondaryGroups(
        Collection $groups,
    ): self {
        return self::fromMessages(
            $groups->first()?->secondaryGroup() ?: '',
            $groups->filter->hasSecondaryGroup(),
        );
    }

    /**
     * @param  Collection<array-key, ValidationGroups>  $groups
     */
    private static function fromMessages(
        string $title,
        Collection $groups,
    ): self {
        return new self(
            title: $title,
            requiredData: $groups
                ->map->message
                ->filter->isMissing
                ->map->name
                ->values()
                ->unique()
                ->all(),
            messages: $groups
                ->map->message
                ->reject->isMissing
                ->map(MessageData::fromMessage(...))
                ->values()
                ->all(),
        );
    }

    /**
     * @param  Collection<array-key, SectionData>  $sections
     */
    private function withSections(
        Collection $sections,
    ): self {
        return new self(
            title: $this->title,
            requiredData: $this->requiredData,
            messages: $this->messages,
            sections: $sections->all(),
        );
    }
}
