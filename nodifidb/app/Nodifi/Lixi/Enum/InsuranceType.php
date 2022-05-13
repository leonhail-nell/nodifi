<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self bodyCorporate()
 * @method static self buildingInsurance()
 * @method static self buildingReplacement()
 * @method static self comprehensive()
 * @method static self consumerCreditInsurance()
 * @method static self disablement()
 * @method static self fire()
 * @method static self homeContentsInsurance()
 * @method static self incomeProtection()
 * @method static self involuntaryUnemployment()
 * @method static self LMI()
 * @method static self landOnly()
 * @method static self lifeInsurance()
 * @method static self other()
 * @method static self professionalIndemnity()
 * @method static self publicLiability()
 * @method static self theft()
 * @method static self thirdParty()
 * @method static self thirdPartyFireAndTheft()
 * @method static self titleInsurance()
 * @method static self trauma()
 *
 * @method static bool isBodyCorporate(int|string $value = null)
 * @method static bool isBuildingInsurance(int|string $value = null)
 * @method static bool isBuildingReplacement(int|string $value = null)
 * @method static bool isComprehensive(int|string $value = null)
 * @method static bool isConsumerCreditInsurance(int|string $value = null)
 * @method static bool isDisablement(int|string $value = null)
 * @method static bool isFire(int|string $value = null)
 * @method static bool isHomeContentsInsurance(int|string $value = null)
 * @method static bool isIncomeProtection(int|string $value = null)
 * @method static bool isInvoluntaryUnemployment(int|string $value = null)
 * @method static bool isLMI(int|string $value = null)
 * @method static bool isLandOnly(int|string $value = null)
 * @method static bool isLifeInsurance(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isProfessionalIndemnity(int|string $value = null)
 * @method static bool isPublicLiability(int|string $value = null)
 * @method static bool isTheft(int|string $value = null)
 * @method static bool isThirdParty(int|string $value = null)
 * @method static bool isThirdPartyFireAndTheft(int|string $value = null)
 * @method static bool isTitleInsurance(int|string $value = null)
 * @method static bool isTrauma(int|string $value = null)
 */
class InsuranceType extends Enum
{
    protected static function values(): array
    {
        return [
            'bodyCorporate' => 'Body Corporate',
            'buildingInsurance' => 'Building Insurance',
            'buildingReplacement' => 'Building Replacement',
            'comprehensive' => 'Comprehensive',
            'consumerCreditInsurance' => 'Consumer Credit Insurance',
            'disablement' => 'Disablement',
            'fire' => 'Fire',
            'homeContentsInsurance' => 'Home Contents Insurance',
            'incomeProtection' => 'Income Protection',
            'involuntaryUnemployment' => 'Involuntary Unemployment',
            'landOnly' => 'Land Only',
            'lifeInsurance' => 'Life Insurance',
            'other' => 'Other',
            'professionalIndemnity' => 'Professional Indemnity',
            'publicLiability' => 'Public Liability',
            'theft' => 'Theft',
            'thirdParty' => 'Third Party',
            'thirdPartyFireAndTheft' => 'Third Party Fire and Theft',
            'titleInsurance' => 'Title Insurance',
            'trauma' => 'Trauma',
        ];
    }
}
