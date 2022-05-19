<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self branchNetwork()
 * @method static self callCentre()
 * @method static self financeBroker()
 * @method static self mortgageBroker()
 * @method static self mortgageManager()
 * @method static self mortgageOriginator()
 * @method static self onlineChannel()
 *
 * @method static bool isBranchNetwork(int|string $value = null)
 * @method static bool isCallCentre(int|string $value = null)
 * @method static bool isFinanceBroker(int|string $value = null)
 * @method static bool isMortgageBroker(int|string $value = null)
 * @method static bool isMortgageManager(int|string $value = null)
 * @method static bool isMortgageOriginator(int|string $value = null)
 * @method static bool isOnlineChannel(int|string $value = null)
 */
class SalesChannelType extends Enum
{
    protected static function values(): array
    {
        return [
            'branchNetwork' => 'Branch Network',
            'callCentre' => 'Call Centre',
            'financeBroker' => 'Finance Broker',
            'mortgageBroker' => 'Mortgage Broker',
            'mortgageManager' => 'Mortgage Manager',
            'mortgageOriginator' => 'Mortgage Originator',
            'onlineChannel' => 'Online Channel',
        ];
    }
}
