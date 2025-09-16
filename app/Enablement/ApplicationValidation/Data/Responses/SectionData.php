<?php

declare(strict_types=1);

namespace App\Enablement\ApplicationValidation\Data\Responses;

use App\Data\Data;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SectionData extends Data
{
    public function __construct(
        public string $title,
        /** @var string[] $requiredData */
        public array $requiredData,
        /** @var \App\Enablement\ApplicationValidation\Data\Responses\MessageData[] $messages */
        public array $messages,
        /** @var \App\Enablement\ApplicationValidation\Data\Responses\SectionData[] $sections */
        public array $sections = [],
    ) {}

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Enablement\ApplicationValidation\Support\ValidationGroups>  $groups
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
     * @param  \Illuminate\Support\Collection<array-key, \App\Enablement\ApplicationValidation\Support\ValidationGroups>  $groups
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
     * @param  \Illuminate\Support\Collection<array-key, \App\Enablement\ApplicationValidation\Support\ValidationGroups>  $groups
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
     * @param  \Illuminate\Support\Collection<array-key, \App\Enablement\ApplicationValidation\Data\Responses\SectionData>  $sections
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
