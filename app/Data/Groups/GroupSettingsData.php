<?php

declare(strict_types=1);

namespace App\Data\Groups;

use App\Casts\GroupSettingsCast;
use Illuminate\Contracts\Database\Eloquent\Castable;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class GroupSettingsData extends Data implements Castable
{
    public function __construct(
        public GroupThemeData $theme,
        public GroupLenderData $lenders,
        public GroupWidgetData $widget,
        public bool $shouldCreateEngagement,
        public bool $canSubmitCoPilot,
        public bool $canUseEquifax,
        public bool $showBrokerAcknowledgement,
    ) {}

    public static function fromArray(array $parameters): GroupSettingsData
    {
        return new self(
            GroupThemeData::fromArray($parameters['theme'] ?? []),
            GroupLenderData::fromArray($parameters['lenders'] ?? []),
            GroupWidgetData::fromArray($parameters['widget'] ?? []),
            $parameters['shouldCreateEngagement'] ?? false,
            $parameters['canSubmitCoPilot'] ?? false,
            $parameters['canUseEquifax'] ?? false,
            $parameters['showBrokerAcknowledgement'] ?? false,
        );
    }

    public static function castUsing(array $arguments)
    {
        return GroupSettingsCast::class;
    }
}
