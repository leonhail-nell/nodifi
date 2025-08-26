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
        public bool $usesCoPilotProcessing,
    ) {}

    public static function fromArray(array $parameters): GroupSettingsData
    {
        return new self(
            theme: GroupThemeData::fromArray($parameters['theme'] ?? []),
            lenders: GroupLenderData::fromArray($parameters['lenders'] ?? []),
            widget: GroupWidgetData::fromArray($parameters['widget'] ?? []),
            shouldCreateEngagement: $parameters['shouldCreateEngagement'] ?? false,
            canSubmitCoPilot: $parameters['canSubmitCoPilot'] ?? false,
            canUseEquifax: $parameters['canUseEquifax'] ?? false,
            showBrokerAcknowledgement: $parameters['showBrokerAcknowledgement'] ?? false,
            usesCoPilotProcessing: $parameters['usesCoPilotProcessing'] ?? false,
        );
    }

    public static function castUsing(array $arguments)
    {
        return GroupSettingsCast::class;
    }
}
