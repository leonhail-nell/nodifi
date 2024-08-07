<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self brokerApplication()
 * @method static self onlineApplication()
 * @method static self overrideCreditDecision()
 * @method static self postBureauCreditDecision()
 * @method static self preBureauCreditDecision()
 * @method static bool isBrokerApplication(int|string $value = null)
 * @method static bool isOnlineApplication(int|string $value = null)
 * @method static bool isOverrideCreditDecision(int|string $value = null)
 * @method static bool isPostBureauCreditDecision(int|string $value = null)
 * @method static bool isPreBureauCreditDecision(int|string $value = null)
 */
class SubmissionType extends Enum
{
    protected static function values(): array
    {
        return [
            'brokerApplication' => 'Broker Application',
            'onlineApplication' => 'Online Application',
            'overrideCreditDecision' => 'Override Credit Decision',
            'postBureauCreditDecision' => 'Post Bureau Credit Decision',
            'preBureauCreditDecision' => 'Pre Bureau Credit Decision',
        ];
    }
}
