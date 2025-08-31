<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Angle\Enums;

use App\Enums\Concerns\TriesFromNull;

enum AssetCategory: string
{
    use TriesFromNull;

    case MotorVehicleAndPrimaryPropertyOwner = 'MV & Primary (Property Owner)';

    case MotorVehicleAndPrimaryNonPropertyOwner = 'MV & Primary (Non Property Owner)';

    case SecondaryPropertyOwner = 'Secondary (Property Owner)';

    case SecondaryNonPropertyOwner = 'Secondary (Non Property Owner)';

    case TertiaryPropertyOwner = 'Tertiary (Property Owner)';

    case TertiaryNonPropertyOwner = 'Tertiary (Non Property Owner)';

    public function isNonTertiaryAssets(): bool
    {
        return in_array($this, [
            self::MotorVehicleAndPrimaryPropertyOwner,
            self::MotorVehicleAndPrimaryNonPropertyOwner,
            self::SecondaryPropertyOwner,
            self::SecondaryNonPropertyOwner,
        ]);
    }
}
