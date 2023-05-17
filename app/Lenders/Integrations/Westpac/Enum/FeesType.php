<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum FeesType: string implements HasLabel
{
    use Labellable;

    case AdValoremStampDuty = 'AdValoremStampDuty';

    case ASICFee = 'ASICFee';

    case EstablishmentFee = 'EstablishmentFee';

    case GoodsInspectionReportFee = 'GoodsInspectionReportFee';

    case Insurance = 'Insurance';

    case MaintenanceFee = 'MaintenanceFee';

    case MonthlyAccountKeepingFee = 'MonthlyAccountKeepingFee';

    case OtherFees = 'OtherFees';

    case RegistrationInterestSecurityFee = 'RegistrationInterestSecurityFee';

    case SearchFee = 'SearchFee';

    public function label(): string
    {
        return match ($this) {
            static::AdValoremStampDuty => 'Ad Valorem Stamp Duty',
            static::ASICFee => 'ASIC Search Fee',
            static::EstablishmentFee => 'Establishment Fee',
            static::GoodsInspectionReportFee => 'Goods Inspection Report Fee',
            static::Insurance => 'Insurance',
            static::MaintenanceFee => 'Maintenance Fee',
            static::MonthlyAccountKeepingFee => 'Monthly Account Keeping Fee',
            static::OtherFees => 'Other Fees',
            static::RegistrationInterestSecurityFee => 'Registration of Interest on Security Fee',
            static::SearchFee => 'Search Fee',
            default => $this->value
        };
    }
}
