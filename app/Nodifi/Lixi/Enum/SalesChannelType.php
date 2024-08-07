<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self branchNetwork()
 * @method static self callCentre()
 * @method static self commercial()
 * @method static self financeBroker()
 * @method static self mortgageBroker()
 * @method static self mortgageManager()
 * @method static self mortgageOriginator()
 * @method static self onlineChannel()
 * @method static self referralPartner()
 * @method static bool isBranchNetwork(int|string $value = null)
 * @method static bool isCallCentre(int|string $value = null)
 * @method static bool isCommercial(int|string $value = null)
 * @method static bool isFinanceBroker(int|string $value = null)
 * @method static bool isMortgageBroker(int|string $value = null)
 * @method static bool isMortgageManager(int|string $value = null)
 * @method static bool isMortgageOriginator(int|string $value = null)
 * @method static bool isOnlineChannel(int|string $value = null)
 * @method static bool isReferralPartner(int|string $value = null)
 */
class SalesChannelType extends Enum
{
    protected static function values(): array
    {
        return [
            'branchNetwork' => 'Branch Network',
            'callCentre' => 'Call Centre',
            'commercial' => 'Commercial',
            'financeBroker' => 'Finance Broker',
            'mortgageBroker' => 'Mortgage Broker',
            'mortgageManager' => 'Mortgage Manager',
            'mortgageOriginator' => 'Mortgage Originator',
            'onlineChannel' => 'Online Channel',
            'referralPartner' => 'Referral Partner',
        ];
    }
}
