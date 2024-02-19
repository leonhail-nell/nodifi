<?php

declare(strict_types=1);

namespace App\Data\Groups;

use App\Casts\GroupSettingsCast;
use Illuminate\Contracts\Database\Eloquent\Castable;
use Spatie\LaravelData\Data;

class GroupSettingsData extends Data implements Castable
{
    public function __construct(
        public GroupThemeData $theme,
        public GroupLenderData $lenders,
        public GroupWidgetData $widget,
        public bool $shouldCreateEngagement,
    ) {
    }

    public static function fromArray(array $parameters): GroupSettingsData
    {
        return new self(
            GroupThemeData::fromArray($parameters['theme'] ?? []),
            GroupLenderData::fromArray($parameters['lenders'] ?? []),
            GroupWidgetData::fromArray($parameters['widget'] ?? []),
            $parameters['should_create_engagement'] ?? false,
        );
    }

    public static function castUsing(array $arguments)
    {
        return GroupSettingsCast::class;
    }
}
