<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self communityTitle()
 * @method static self companyTitle()
 * @method static self crownLand()
 * @method static self crownLease()
 * @method static self freehold()
 * @method static self groupTitlesPlan()
 * @method static self leasehold()
 * @method static self miscellaneousShackLeases()
 * @method static self moietyTitle()
 * @method static self none()
 * @method static self otherTitle()
 * @method static self purpleTitle()
 * @method static self strataTitle()
 * @method static self stratumTitle()
 * @method static self surveyStrataTitle()
 * @method static self unitTitle()
 *
 * @method static bool isCommunityTitle(int|string $value = null)
 * @method static bool isCompanyTitle(int|string $value = null)
 * @method static bool isCrownLand(int|string $value = null)
 * @method static bool isCrownLease(int|string $value = null)
 * @method static bool isFreehold(int|string $value = null)
 * @method static bool isGroupTitlesPlan(int|string $value = null)
 * @method static bool isLeasehold(int|string $value = null)
 * @method static bool isMiscellaneousShackLeases(int|string $value = null)
 * @method static bool isMoietyTitle(int|string $value = null)
 * @method static bool isNone(int|string $value = null)
 * @method static bool isOtherTitle(int|string $value = null)
 * @method static bool isPurpleTitle(int|string $value = null)
 * @method static bool isStrataTitle(int|string $value = null)
 * @method static bool isStratumTitle(int|string $value = null)
 * @method static bool isSurveyStrataTitle(int|string $value = null)
 * @method static bool isUnitTitle(int|string $value = null)
 */
class TenureType extends Enum
{
    protected static function values(): array
    {
        return [
            'communityTitle' => 'Community Title',
            'companyTitle' => 'Company Title',
            'crownLand' => 'Crown Land',
            'crownLease' => 'Crown Lease',
            'freehold' => 'Freehold',
            'groupTitlesPlan' => 'Group Titles Plan',
            'leasehold' => 'Leasehold',
            'miscellaneousShackLeases' => 'Miscellaneous Shack Leases',
            'moietyTitle' => 'Moiety Title',
            'none' => 'None',
            'otherTitle' => 'Other Title',
            'purpleTitle' => 'Purple Title',
            'strataTitle' => 'Strata Title',
            'stratumTitle' => 'Stratum Title',
            'surveyStrataTitle' => 'Survey Strata Title',
            'unitTitle' => 'Unit Title',
        ];
    }
}
