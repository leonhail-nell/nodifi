<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self careOfPostOffice()
 * @method static self communityMailAgent()
 * @method static self communityMailBag()
 * @method static self communityPostalAgent()
 * @method static self freepost()
 * @method static self GPOBox()
 * @method static self lockedBag()
 * @method static self mailBag()
 * @method static self mailService()
 * @method static self POBox()
 * @method static self postalMailBag()
 * @method static self posteRestante()
 * @method static self privateBag()
 * @method static self roadsideDelivery()
 * @method static self roadsideMailBag()
 * @method static self roadsideMailBox()
 * @method static self roadsideMailService()
 * @method static self ruralMailBag()
 * @method static bool isCareOfPostOffice(int|string $value = null)
 * @method static bool isCommunityMailAgent(int|string $value = null)
 * @method static bool isCommunityMailBag(int|string $value = null)
 * @method static bool isCommunityPostalAgent(int|string $value = null)
 * @method static bool isFreepost(int|string $value = null)
 * @method static bool isGPOBox(int|string $value = null)
 * @method static bool isLockedBag(int|string $value = null)
 * @method static bool isMailBag(int|string $value = null)
 * @method static bool isMailService(int|string $value = null)
 * @method static bool isPOBox(int|string $value = null)
 * @method static bool isPostalMailBag(int|string $value = null)
 * @method static bool isPosteRestante(int|string $value = null)
 * @method static bool isPrivateBag(int|string $value = null)
 * @method static bool isRoadsideDelivery(int|string $value = null)
 * @method static bool isRoadsideMailBag(int|string $value = null)
 * @method static bool isRoadsideMailBox(int|string $value = null)
 * @method static bool isRoadsideMailService(int|string $value = null)
 * @method static bool isRuralMailBag(int|string $value = null)
 */
class PoBoxType extends Enum
{
    protected static function values(): array
    {
        return [
            'careOfPostOffice' => 'Care of Post Office',
            'communityMailAgent' => 'Community Mail Agent',
            'communityMailBag' => 'Community Mail Bag',
            'communityPostalAgent' => 'Community Postal Agent',
            'freepost' => 'Freepost',
            'GPOBox' => 'GPO Box',
            'lockedBag' => 'Locked Bag',
            'mailBag' => 'Mail Bag',
            'mailService' => 'Mail Service',
            'POBox' => 'PO Box',
            'postalMailBag' => 'Postal Mail Bag',
            'posteRestante' => 'Poste Restante',
            'privateBag' => 'Private Bag',
            'roadsideDelivery' => 'Roadside Delivery',
            'roadsideMailBag' => 'Roadside Mail Bag',
            'roadsideMailBox' => 'Roadside Mail Box',
            'roadsideMailService' => 'Roadside Mail Service',
            'ruralMailBag' => 'Rural Mail Bag',
        ];
    }
}
