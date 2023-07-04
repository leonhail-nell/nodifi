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
            self::AdValoremStampDuty => 'Ad Valorem Stamp Duty',
            self::ASICFee => 'ASIC Search Fee',
            self::EstablishmentFee => 'Establishment Fee',
            self::GoodsInspectionReportFee => 'Goods Inspection Report Fee',
            self::Insurance => 'Insurance',
            self::MaintenanceFee => 'Maintenance Fee',
            self::MonthlyAccountKeepingFee => 'Monthly Account Keeping Fee',
            self::OtherFees => 'Other Fees',
            self::RegistrationInterestSecurityFee => 'Registration of Interest on Security Fee',
            self::SearchFee => 'Search Fee',
            default => $this->value
        };
    }
}
