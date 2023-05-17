<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\ToolsOfTradeFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SubFinancedGoodType: string implements HasLabel
{
    use Labellable;

    case Camera = 'Camera';

    case PowerTools = 'PowerTools';

    case SurveyingEquipment = 'SurveyingEquipment';

    case ToolsLaserBeam = 'ToolsLaserBeam';

    case ToolsGeneral = 'ToolsGeneral';

    case OtherToolsOfTrade = 'OtherToolsOfTrade';

    public function label(): string
    {
        return match ($this) {
            static::Camera => 'Camera',
            static::PowerTools => 'Power Tools',
            static::SurveyingEquipment => 'Surveying Equipment',
            static::ToolsLaserBeam => 'Tools - Laser Beam',
            static::ToolsGeneral => 'Tools General',
            static::OtherToolsOfTrade => 'Other',
            default => $this->value
        };
    }
}
