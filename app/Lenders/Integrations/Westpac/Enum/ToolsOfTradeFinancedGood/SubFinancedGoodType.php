<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\ToolsOfTradeFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Lenders\Integrations\Westpac\Contracts\SubFinancedGoodType as SubFinancedGoodTypeContract;

enum SubFinancedGoodType: string implements HasLabel, SubFinancedGoodTypeContract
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
            self::Camera => 'Camera',
            self::PowerTools => 'Power Tools',
            self::SurveyingEquipment => 'Surveying Equipment',
            self::ToolsLaserBeam => 'Tools - Laser Beam',
            self::ToolsGeneral => 'Tools General',
            self::OtherToolsOfTrade => 'Other', // @phpstan-ignore-line
            default => $this->value
        };
    }
}
