<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\ApplicationType;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self consumerLoan()
 * @method static self chattelMortgage()
 * @method static self novatedLease()
 * @method static bool isConsumerloan(int|string $value = null)
 * @method static bool isChattelMortgage(int|string $value = null)
 * @method static bool isNovatedlease(int|string $value = null)
 */
class FinanceType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            ApplicationType::consumerIndividual()->value => self::consumerLoan()->value,
            ApplicationType::consumerIndividualNonBorrowingSpouse()->value => self::consumerLoan()->value,
            ApplicationType::consumerJoint()->value => self::consumerLoan()->value,
            ApplicationType::commercialCompany()->value => self::chattelMortgage()->value,
            ApplicationType::commercialPartnership()->value => self::chattelMortgage()->value,
            ApplicationType::commercialPAYGChattelMortgage()->value => self::chattelMortgage()->value,
            ApplicationType::commercialSoleTrader()->value => self::chattelMortgage()->value,
            ApplicationType::commercialTrustIndividualTrustee()->value => self::chattelMortgage()->value,
            ApplicationType::commercialTrustCompanyTrustee()->value => self::chattelMortgage()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return ApplicationType::class;
    }

    protected static function values(): array
    {
        return [
            'consumerLoan' => 'CONSUMER_LOAN',
            'chattelMortgage' => 'CHATTEL_MORTGAGE',
            'novatedLease' => 'NOVATED_LEASE',
        ];
    }
}
